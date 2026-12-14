<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InternshipPeriod extends Model
{
    use HasFactory;

    public const STATUS_OPEN = 'Dibuka';
    public const STATUS_CLOSED = 'Ditutup';
    public const STATUS_FULL = 'Kuota Penuh';
    public const STATUS_NOT_STARTED = 'Belum Dibuka';
    public const STATUS_INACTIVE = 'Nonaktif';

    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'registration_start',
        'registration_end',
        'quota',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'registration_start' => 'date',
            'registration_end' => 'date',
            'quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeWithQuotaStats(Builder $query): Builder
    {
        return $query
            ->withCount([
                'applicants as accepted_count' => fn (Builder $q) => $q->where('status', Applicant::STATUS_DITERIMA),
                'applicants as completed_count' => fn (Builder $q) => $q->where('status', Applicant::STATUS_SELESAI),
                'applicants as pending_count' => fn (Builder $q) => $q->where('status', Applicant::STATUS_MENUNGGU),
                'applicants as rejected_count' => fn (Builder $q) => $q->where('status', Applicant::STATUS_DITOLAK),
                'applicants as occupied_count' => fn (Builder $q) => $q->whereIn('status', [
                    Applicant::STATUS_DITERIMA,
                    Applicant::STATUS_SELESAI,
                ]),
            ]);
    }

    public function acceptedCount(): int
    {
        return (int) ($this->accepted_count
            ?? $this->applicants()->where('status', Applicant::STATUS_DITERIMA)->count());
    }

    public function occupiedCount(): int
    {
        return (int) ($this->occupied_count
            ?? $this->applicants()->whereIn('status', [
                Applicant::STATUS_DITERIMA,
                Applicant::STATUS_SELESAI,
            ])->count());
    }

    public function availableQuota(): int
    {
        return max(0, $this->quota - $this->occupiedCount());
    }

    public function isFull(): bool
    {
        return $this->availableQuota() <= 0;
    }

    public function isRegistrationOpen(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $today = now()->startOfDay();

        return $today->betweenIncluded($this->registration_start, $this->registration_end)
            && ! $this->isFull();
    }

    public function registrationStatus(): string
    {
        if (! $this->is_active) {
            return self::STATUS_INACTIVE;
        }

        $today = now()->startOfDay();

        if ($today->lt($this->registration_start)) {
            return self::STATUS_NOT_STARTED;
        }

        if ($today->gt($this->registration_end)) {
            return self::STATUS_CLOSED;
        }

        if ($this->isFull()) {
            return self::STATUS_FULL;
        }

        return self::STATUS_OPEN;
    }

    public function statusTone(): string
    {
        return match ($this->registrationStatus()) {
            self::STATUS_OPEN => 'success',
            self::STATUS_FULL, self::STATUS_CLOSED => 'danger',
            self::STATUS_NOT_STARTED => 'warning',
            default => 'muted',
        };
    }
}
