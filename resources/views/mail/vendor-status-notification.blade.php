<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pemberitahuan Status Pendaftaran</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.6; color: #1a1a1a; background-color: #f7f5f0; margin: 0; padding: 20px; }
        .container { max-width: 580px; margin: 0 auto; background: #ffffff; border-radius: 12px; border: 1px solid #e5e0d8; padding: 32px; }
        .header { text-align: center; margin-bottom: 24px; border-bottom: 1px solid #eee; padding-bottom: 16px; }
        .logo { font-size: 24px; font-weight: bold; color: #C87955; letter-spacing: -0.5px; }
        .box { padding: 16px; border-radius: 8px; margin: 20px 0; font-size: 14px; }
        .box-approved { background-color: #f0f7f2; border: 1px solid #c3e6cb; color: #155724; }
        .box-revision { background-color: #fff9e6; border: 1px solid #ffeeba; color: #856404; }
        .box-rejected { background-color: #fdf2f2; border: 1px solid #f5c6cb; color: #721c24; }
        .btn { display: inline-block; background-color: #1a1a1a; color: #ffffff !important; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; margin: 20px 0; }
        .footer { font-size: 12px; color: #777; margin-top: 30px; text-align: center; border-top: 1px solid #eee; padding-top: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">SiPBarang</div>
            <p style="margin: 4px 0 0; color: #666; font-size: 14px;">Sistem Informasi Pengadaan Barang</p>
        </div>
        
        <p>Halo, <strong>{{ $registration->pic_name }}</strong> ({{ $registration->company_name }}),</p>
        <p>Berikut adalah perkembangan status untuk pendaftaran vendor nomor: <strong>{{ $registration->registration_number }}</strong>.</p>
        
        @if ($statusType === 'approved')
            <div class="box box-approved">
                <h3 style="margin-top: 0; color: #155724;">Pendaftaran Disetujui!</h3>
                <p style="margin-bottom: 0;">Selamat, pendaftaran perusahaan Anda telah diverifikasi dan disetujui oleh Super Admin. Akun portal vendor Anda telah aktif. Anda dapat masuk menggunakan email PIC (<strong>{{ $registration->pic_email }}</strong>) dan password yang Anda daftarkan.</p>
            </div>
            @if ($actionUrl)
                <div style="text-align: center;">
                    <a href="{{ $actionUrl }}" class="btn">Masuk ke Portal Vendor</a>
                </div>
            @endif
        @elseif ($statusType === 'revision_required')
            <div class="box box-revision">
                <h3 style="margin-top: 0; color: #856404;">Perlu Perbaikan / Revisi Dokumen</h3>
                <p>Super Admin telah memeriksa berkas Anda dan meminta perbaikan dengan catatan berikut:</p>
                <div style="background: #ffffff; padding: 12px; border-radius: 6px; border: 1px solid #e0d8b0; font-style: italic;">
                    "{{ $messageNote }}"
                </div>
                <p style="margin-top: 12px; margin-bottom: 0;">Silakan perbarui data atau dokumen melalui tombol di bawah ini:</p>
            </div>
            @if ($actionUrl)
                <div style="text-align: center;">
                    <a href="{{ $actionUrl }}" class="btn">Kirim Revisi Sekarang</a>
                </div>
            @endif
        @elseif ($statusType === 'rejected')
            <div class="box box-rejected">
                <h3 style="margin-top: 0; color: #721c24;">Pendaftaran Ditolak</h3>
                <p>Mohon maaf, pendaftaran vendor perusahaan Anda belum dapat kami setujui karena alasan berikut:</p>
                <div style="background: #ffffff; padding: 12px; border-radius: 6px; border: 1px solid #f5c6cb; font-style: italic;">
                    "{{ $messageNote }}"
                </div>
            </div>
        @endif
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} SiPBarang. Email ini dibuat secara otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>
