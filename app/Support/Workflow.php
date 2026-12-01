<?php

namespace App\Support;

class Workflow
{
    public const PR_STATUSES = [
        'draft' => 'Draft',
        'menunggu_persetujuan' => 'Menunggu Persetujuan',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'diproses' => 'Diproses Pengadaan',
        'po_dibuat' => 'PO Dibuat',
        'menunggu_konfirmasi_vendor' => 'Menunggu Konfirmasi Vendor',
        'dalam_pengiriman' => 'Dalam Pengiriman',
        'menunggu_penerimaan' => 'Menunggu Penerimaan',
        'diterima_sebagian' => 'Diterima Sebagian',
        'perlu_retur' => 'Perlu Retur / Pengiriman Ulang',
        'selesai' => 'Selesai',
    ];

    public const PO_STATUSES = [
        'dibuat' => 'Draft PO',
        'menunggu_konfirmasi_vendor' => 'Menunggu Konfirmasi Vendor',
        'dikonfirmasi_vendor' => 'Dikonfirmasi Vendor',
        'dalam_pengiriman' => 'Dalam Pengiriman',
        'menunggu_penerimaan' => 'Menunggu Penerimaan',
        'diterima_sebagian' => 'Diterima Sebagian',
        'perlu_retur' => 'Perlu Retur',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const GR_STATUSES = [
        'draft' => 'Draft',
        'sebagian' => 'Diterima Sebagian',
        'lengkap' => 'Diterima Lengkap',
    ];

    public const RETURN_STATUSES = [
        'diminta' => 'Diminta',
        'dikonfirmasi' => 'Dikonfirmasi Vendor',
        'dikirim_ulang' => 'Dikirim Ulang',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    public const CONDITIONS = [
        'baik' => 'Baik',
        'rusak' => 'Rusak',
        'tidak_sesuai' => 'Tidak Sesuai',
    ];

    public const VENDOR_REG_STATUSES = [
        'pending' => 'Menunggu Verifikasi',
        'under_review' => 'Sedang Diperiksa',
        'revision_required' => 'Perlu Perbaikan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    public const ROLES = [
        'super_admin' => 'Super Admin',
        'staff' => 'Staff / Unit Kerja',
        'approver' => 'Approver / Manajer',
        'procurement' => 'Staff Pengadaan',
        'vendor' => 'Vendor / Supplier',
    ];

    public static function roleLabel(?string $role): string
    {
        return self::ROLES[$role] ?? 'Pengguna';
    }

    public static function prLabel(?string $status): string
    {
        return self::PR_STATUSES[$status] ?? 'Tidak diketahui';
    }

    public static function poLabel(?string $status): string
    {
        return self::PO_STATUSES[$status] ?? 'Tidak diketahui';
    }

    public static function grLabel(?string $status): string
    {
        return self::GR_STATUSES[$status] ?? 'Tidak diketahui';
    }

    public static function returnLabel(?string $status): string
    {
        return self::RETURN_STATUSES[$status] ?? 'Tidak diketahui';
    }

    public static function conditionLabel(?string $condition): string
    {
        return self::CONDITIONS[$condition] ?? 'Tidak diketahui';
    }

    public static function vendorRegLabel(?string $status): string
    {
        return self::VENDOR_REG_STATUSES[$status] ?? 'Tidak diketahui';
    }
}
