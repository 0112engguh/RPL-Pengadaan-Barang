<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorRegistration extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_REVISION_REQUIRED = 'revision_required';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING => 'Menunggu Verifikasi',
        self::STATUS_UNDER_REVIEW => 'Sedang Diperiksa',
        self::STATUS_REVISION_REQUIRED => 'Perlu Perbaikan',
        self::STATUS_APPROVED => 'Disetujui',
        self::STATUS_REJECTED => 'Ditolak',
    ];

    public const BUSINESS_TYPES = [
        'PT' => 'Perseroan Terbatas (PT)',
        'CV' => 'Persekutuan Komanditer (CV)',
        'UD' => 'Usaha Dagang (UD)',
        'Perorangan' => 'Perorangan',
        'Lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'registration_number',
        'company_name',
        'business_type',
        'npwp',
        'nib',
        'company_email',
        'company_phone',
        'address',
        'website',
        'pic_name',
        'pic_position',
        'pic_email',
        'pic_phone',
        'pic_password',
        'status',
        'email_verified_at',
        'verification_token',
        'revision_notes',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'approved_vendor_id',
        'approved_user_id',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function documents(): HasMany
    {
        return $this->hasMany(VendorRegistrationDocument::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(VendorRegistrationHistory::class)->latest();
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approvedVendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'approved_vendor_id');
    }

    public function approvedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_user_id');
    }

    public function scopeSearch($query, ?string $search)
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('company_name', 'like', "%{$search}%")
                ->orWhere('registration_number', 'like', "%{$search}%")
                ->orWhere('pic_name', 'like', "%{$search}%")
                ->orWhere('company_email', 'like', "%{$search}%")
                ->orWhere('pic_email', 'like', "%{$search}%")
                ->orWhere('npwp', 'like', "%{$search}%")
                ->orWhere('nib', 'like', "%{$search}%");
        });
    }

    public function scopeStatus($query, ?string $status)
    {
        if (! $status || $status === 'all') {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isUnderReview(): bool
    {
        return $this->status === self::STATUS_UNDER_REVIEW;
    }

    public function isRevisionRequired(): bool
    {
        return $this->status === self::STATUS_REVISION_REQUIRED;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isEmailVerified(): bool
    {
        return ! is_null($this->email_verified_at);
    }

    public static function statusLabel(?string $status): string
    {
        return self::STATUSES[$status] ?? 'Tidak diketahui';
    }
}
