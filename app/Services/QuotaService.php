<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Admin;
use App\Models\Applicant;
use App\Models\InternshipPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuotaService
{
    /**
     * Accept an applicant, respecting the period quota with a row lock.
     *
     * @throws ValidationException
     */
    public function accept(Applicant $applicant, Admin $admin, ?string $note = null): Applicant
    {
        return DB::transaction(function () use ($applicant, $admin, $note) {
            $period = InternshipPeriod::query()
                ->whereKey($applicant->internship_period_id)
                ->lockForUpdate()
                ->firstOrFail();

            $fresh = Applicant::query()->whereKey($applicant->getKey())->lockForUpdate()->firstOrFail();

            if ($fresh->status === Applicant::STATUS_DITERIMA) {
                return $fresh;
            }

            if (! in_array($fresh->status, [Applicant::STATUS_MENUNGGU, Applicant::STATUS_DITOLAK, Applicant::STATUS_PERLU_PERBAIKAN], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Peserta berstatus '.$fresh->statusLabel().' tidak dapat diterima kembali.',
                ]);
            }

            $occupied = Applicant::query()
                ->where('internship_period_id', $period->id)
                ->whereIn('status', [Applicant::STATUS_DITERIMA, Applicant::STATUS_SELESAI])
                ->whereKeyNot($fresh->getKey())
                ->count();

            if ($occupied >= $period->quota) {
                throw ValidationException::withMessages([
                    'quota' => 'Kuota periode ini sudah penuh. Tidak dapat menerima peserta tambahan.',
                ]);
            }

            $fresh->forceFill([
                'status' => Applicant::STATUS_DITERIMA,
                'admin_note' => $note,
                'rejection_reason' => null,
                'revision_note' => null,
                'status_changed_by' => $admin->id,
                'status_changed_at' => now(),
                'verified_at' => now(),
                'verified_by' => $admin->id,
            ])->save();

            ActivityLog::record(
                'applicant.accepted',
                'Menerima pendaftar '.$fresh->full_name.' ('.$fresh->registration_number.').',
                $fresh,
                $admin->id,
            );

            return $fresh;
        });
    }

    /**
     * Reject an applicant. If previously accepted, quota becomes available again.
     *
     * @throws ValidationException
     */
    public function reject(Applicant $applicant, Admin $admin, ?string $reason = null): Applicant
    {
        return DB::transaction(function () use ($applicant, $admin, $reason) {
            $fresh = Applicant::query()->whereKey($applicant->getKey())->lockForUpdate()->firstOrFail();

            if ($fresh->status === Applicant::STATUS_DITOLAK) {
                return $fresh;
            }

            if ($fresh->status === Applicant::STATUS_SELESAI) {
                throw ValidationException::withMessages([
                    'status' => 'Peserta yang sudah selesai tidak dapat ditolak.',
                ]);
            }

            if (blank($reason)) {
                throw ValidationException::withMessages([
                    'reason' => 'Alasan penolakan wajib diisi.',
                ]);
            }

            $fresh->forceFill([
                'status' => Applicant::STATUS_DITOLAK,
                'admin_note' => $reason,
                'rejection_reason' => $reason,
                'revision_note' => null,
                'status_changed_by' => $admin->id,
                'status_changed_at' => now(),
                'verified_at' => now(),
                'verified_by' => $admin->id,
            ])->save();

            ActivityLog::record(
                'applicant.rejected',
                'Menolak pendaftar '.$fresh->full_name.' ('.$fresh->registration_number.').',
                $fresh,
                $admin->id,
            );

            return $fresh;
        });
    }

    /**
     * Request document/data revision from a pending applicant. Does not affect quota.
     *
     * @throws ValidationException
     */
    public function requestRevision(Applicant $applicant, Admin $admin, ?string $note = null): Applicant
    {
        return DB::transaction(function () use ($applicant, $admin, $note) {
            $fresh = Applicant::query()->whereKey($applicant->getKey())->lockForUpdate()->firstOrFail();

            if (! in_array($fresh->status, [Applicant::STATUS_MENUNGGU, Applicant::STATUS_PERLU_PERBAIKAN], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Peserta berstatus '.$fresh->statusLabel().' tidak dapat diminta perbaikan.',
                ]);
            }

            if (blank($note)) {
                throw ValidationException::withMessages([
                    'revision_note' => 'Catatan perbaikan wajib diisi.',
                ]);
            }

            $fresh->forceFill([
                'status' => Applicant::STATUS_PERLU_PERBAIKAN,
                'admin_note' => $note,
                'revision_note' => $note,
                'rejection_reason' => null,
                'status_changed_by' => $admin->id,
                'status_changed_at' => now(),
                'verified_at' => now(),
                'verified_by' => $admin->id,
            ])->save();

            ActivityLog::record(
                'applicant.revision_requested',
                'Meminta perbaikan dokumen '.$fresh->full_name.' ('.$fresh->registration_number.'): '.$note,
                $fresh,
                $admin->id,
            );

            return $fresh;
        });
    }

    /**
     * Mark an accepted applicant as finished (still occupies quota).
     *
     * @throws ValidationException
     */
    public function complete(Applicant $applicant, Admin $admin, ?string $note = null): Applicant
    {
        return DB::transaction(function () use ($applicant, $admin, $note) {
            $fresh = Applicant::query()->whereKey($applicant->getKey())->lockForUpdate()->firstOrFail();

            if ($fresh->status === Applicant::STATUS_SELESAI) {
                return $fresh;
            }

            if ($fresh->status !== Applicant::STATUS_DITERIMA) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya peserta berstatus Diterima yang dapat ditandai selesai.',
                ]);
            }

            $fresh->forceFill([
                'status' => Applicant::STATUS_SELESAI,
                'admin_note' => $note ?? $fresh->admin_note,
                'status_changed_by' => $admin->id,
                'status_changed_at' => now(),
            ])->save();

            ActivityLog::record(
                'applicant.completed',
                'Menandai selesai peserta '.$fresh->full_name.' ('.$fresh->registration_number.').',
                $fresh,
                $admin->id,
            );

            return $fresh;
        });
    }

    public function verifyDocument(Applicant $applicant, Admin $admin): Applicant
    {
        $applicant->forceFill([
            'document_verified_at' => now(),
            'document_verified_by' => $admin->id,
        ])->save();

        ActivityLog::record(
            'applicant.document_verified',
            'Memverifikasi dokumen '.$applicant->full_name.' ('.$applicant->registration_number.').',
            $applicant,
            $admin->id,
        );

        return $applicant;
    }
}
