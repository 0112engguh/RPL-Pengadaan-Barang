const labels = {
    draft: 'Draft',
    menunggu_persetujuan: 'Menunggu Persetujuan',
    disetujui: 'Disetujui',
    ditolak: 'Ditolak',
    diproses: 'Diproses Pengadaan',
    po_dibuat: 'PO Dibuat',
    menunggu_konfirmasi_vendor: 'Menunggu Konfirmasi Vendor',
    dikonfirmasi_vendor: 'Dikonfirmasi Vendor',
    dalam_pengiriman: 'Dalam Pengiriman',
    menunggu_penerimaan: 'Menunggu Penerimaan',
    diterima_sebagian: 'Diterima Sebagian',
    perlu_retur: 'Perlu Retur',
    selesai: 'Selesai',
    dibatalkan: 'Dibatalkan',
    lengkap: 'Diterima Lengkap',
    sebagian: 'Diterima Sebagian',
    diminta: 'Diminta',
    dikonfirmasi: 'Dikonfirmasi',
    dikirim_ulang: 'Dikirim Ulang',
    dikirim: 'Dikirim',
    terlambat: 'Terlambat',
    diterima: 'Diterima',
    baik: 'Baik',
    rusak: 'Rusak',
    tidak_sesuai: 'Tidak Sesuai',
    pending: 'Menunggu Verifikasi',
    under_review: 'Sedang Diperiksa',
    revision_required: 'Perlu Perbaikan',
    approved: 'Disetujui',
    rejected: 'Ditolak',
};

const tones = {
    draft: 'neutral',
    menunggu_persetujuan: 'amber',
    disetujui: 'sage',
    ditolak: 'red',
    diproses: 'peach',
    po_dibuat: 'peach',
    menunggu_konfirmasi_vendor: 'amber',
    dikonfirmasi_vendor: 'peach',
    dalam_pengiriman: 'peach',
    menunggu_penerimaan: 'amber',
    diterima_sebagian: 'amber',
    perlu_retur: 'red',
    selesai: 'sage',
    dibatalkan: 'neutral',
    lengkap: 'sage',
    sebagian: 'amber',
    diminta: 'amber',
    dikonfirmasi: 'peach',
    dikirim_ulang: 'peach',
    dikirim: 'peach',
    terlambat: 'red',
    diterima: 'sage',
    baik: 'sage',
    rusak: 'red',
    tidak_sesuai: 'red',
    pending: 'amber',
    under_review: 'peach',
    revision_required: 'amber',
    approved: 'sage',
    rejected: 'red',
};

export function statusLabel(status) {
    return labels[status] || status || '—';
}

export function statusTone(status) {
    return tones[status] || 'neutral';
}

export const roleLabels = {
    super_admin: 'Super Admin',
    staff: 'Staff / Unit Kerja',
    approver: 'Approver / Manajer',
    procurement: 'Staff Pengadaan',
    vendor: 'Vendor / Supplier',
};

export function rupiah(value) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number(value || 0));
}

export function number(value) {
    return new Intl.NumberFormat('id-ID').format(Number(value || 0));
}

export function dateLabel(value) {
    if (!value) return '—';
    return value;
}
