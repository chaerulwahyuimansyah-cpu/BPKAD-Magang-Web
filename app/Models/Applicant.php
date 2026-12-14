<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Applicant extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'MENUNGGU';
    public const STATUS_DITERIMA = 'DITERIMA';
    public const STATUS_DITOLAK = 'DITOLAK';
    public const STATUS_SELESAI = 'SELESAI';
    public const STATUS_PERLU_PERBAIKAN = 'PERLU_PERBAIKAN';

    public const STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DITERIMA,
        self::STATUS_DITOLAK,
        self::STATUS_SELESAI,
        self::STATUS_PERLU_PERBAIKAN,
    ];

    protected $fillable = [
        'registration_number',
        'internship_period_id',
        'full_name',
        'identity_number',
        'institution',
        'major',
        'email',
        'whatsapp',
        'address',
        'motivation',
        'document_path',
        'certificate_path',
        'status',
        'admin_note',
        'rejection_reason',
        'revision_note',
        'status_changed_by',
        'status_changed_at',
        'verified_at',
        'verified_by',
        'document_verified_at',
        'document_verified_by',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'document_verified_at' => 'datetime',
            'status_changed_at' => 'datetime',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(InternshipPeriod::class, 'internship_period_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'verified_by');
    }

    public function documentVerifier(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'document_verified_by');
    }

    public function statusChanger(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'status_changed_by');
    }

    public function isDocumentVerified(): bool
    {
        return $this->document_verified_at !== null;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $term = '%'.trim($term).'%';

        return $query->where(function (Builder $q) use ($term) {
            $q->where('full_name', 'like', $term)
                ->orWhere('registration_number', 'like', $term)
                ->orWhere('identity_number', 'like', $term)
                ->orWhere('institution', 'like', $term)
                ->orWhere('email', 'like', $term)
                ->orWhere('whatsapp', 'like', $term);
        });
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (in_array($status, self::STATUSES, true)) {
            return $query->where('status', $status);
        }

        return $query;
    }

    public function scopePeriod(Builder $query, $periodId): Builder
    {
        if ($periodId) {
            return $query->where('internship_period_id', $periodId);
        }

        return $query;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu',
            self::STATUS_DITERIMA => 'Diterima',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_PERLU_PERBAIKAN => 'Perlu Perbaikan',
            default => $this->status,
        };
    }

    public function statusTone(): string
    {
        return match ($this->status) {
            self::STATUS_DITERIMA => 'success',
            self::STATUS_DITOLAK => 'danger',
            self::STATUS_SELESAI => 'info',
            self::STATUS_PERLU_PERBAIKAN => 'revision',
            default => 'warning',
        };
    }

    public function isAccepted(): bool
    {
        return in_array($this->status, [self::STATUS_DITERIMA, self::STATUS_SELESAI], true);
    }
}
