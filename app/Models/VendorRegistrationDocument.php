<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorRegistrationDocument extends Model
{
    use HasFactory;

    public const TYPE_NIB = 'nib';
    public const TYPE_NPWP = 'npwp';
    public const TYPE_COMPANY_PROFILE = 'company_profile';
    public const TYPE_CERTIFICATE = 'certificate';

    public const TYPES = [
        self::TYPE_NIB => 'Dokumen NIB',
        self::TYPE_NPWP => 'Dokumen NPWP',
        self::TYPE_COMPANY_PROFILE => 'Profil Perusahaan',
        self::TYPE_CERTIFICATE => 'Sertifikat / Dokumen Pendukung',
    ];

    protected $fillable = [
        'vendor_registration_id',
        'document_type',
        'file_name',
        'file_path',
        'file_size',
        'mime_type',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(VendorRegistration::class, 'vendor_registration_id');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->document_type] ?? $this->document_type;
    }

    public function formattedSize(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' bytes';
    }
}
