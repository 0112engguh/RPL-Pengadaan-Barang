<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorRegistrationHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_registration_id',
        'user_id',
        'action',
        'status_before',
        'status_after',
        'note',
    ];

    public const ACTIONS = [
        'submitted' => 'Pendaftaran Diajukan',
        'email_verified' => 'Email Terverifikasi',
        'under_review' => 'Mulai Diperiksa',
        'revision_requested' => 'Permintaan Revisi',
        'revision_submitted' => 'Revisi Diajukan Kembali',
        'approved' => 'Pendaftaran Disetujui',
        'rejected' => 'Pendaftaran Ditolak',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(VendorRegistration::class, 'vendor_registration_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actionLabel(): string
    {
        return self::ACTIONS[$this->action] ?? $this->action;
    }
}
