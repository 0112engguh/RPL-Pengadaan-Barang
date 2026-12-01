<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Verifikasi Email Vendor</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.6; color: #1a1a1a; background-color: #f7f5f0; margin: 0; padding: 20px; }
        .container { max-width: 580px; margin: 0 auto; background: #ffffff; border-radius: 12px; border: 1px solid #e5e0d8; padding: 32px; }
        .header { text-align: center; margin-bottom: 24px; border-bottom: 1px solid #eee; padding-bottom: 16px; }
        .logo { font-size: 24px; font-weight: bold; color: #C87955; letter-spacing: -0.5px; }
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
        
        <h2>Verifikasi Email Pendaftaran Vendor</h2>
        <p>Halo, <strong>{{ $registration->pic_name }}</strong> ({{ $registration->company_name }}),</p>
        <p>Terima kasih telah mendaftar sebagai vendor di SiPBarang. Nomor registrasi Anda adalah: <strong>{{ $registration->registration_number }}</strong>.</p>
        <p>Silakan klik tombol di bawah ini untuk memverifikasi alamat email Anda agar pendaftaran dapat segera diperiksa oleh Super Admin:</p>
        
        <div style="text-align: center;">
            <a href="{{ $verificationUrl }}" class="btn">Verifikasi Email Saya</a>
        </div>
        
        <p style="font-size: 13px; color: #666;">Jika tombol di atas tidak dapat diklik, salin dan tempel tautan berikut ke peramban Anda:<br>
            <a href="{{ $verificationUrl }}" style="color: #C87955; word-break: break-all;">{{ $verificationUrl }}</a>
        </p>
        
        <p>Setelah email Anda diverifikasi, tim Super Admin kami akan meninjau data dan dokumen persyaratan perusahaan Anda.</p>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} SiPBarang. Email ini dibuat secara otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>
