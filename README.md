# SiPBarang — Sistem Informasi Pengadaan Barang

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="320" alt="Laravel Logo">
</p>

<p align="center">
  <a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12"></a>
  <a href="https://vuejs.org"><img src="https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white" alt="Vue 3"></a>
  <a href="https://inertiajs.com"><img src="https://img.shields.io/badge/Inertia.js-3.x-9553E9?style=for-the-badge&logo=inertia&logoColor=white" alt="Inertia.js"></a>
  <a href="https://tailwindcss.com"><img src="https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS"></a>
  <a href="https://www.mysql.com"><img src="https://img.shields.io/badge/MySQL-8.x-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL"></a>
</p>

---

## 📌 Tentang SiPBarang

**SiPBarang** (*Sistem Informasi Pengadaan Barang*) adalah platform manajemen pengadaan barang terpadu berbasis web yang dirancang untuk mengotomatisasi seluruh siklus pengadaan barang (*procurement lifecycle*). 

Sistem ini menghubungkan berbagai unit kerja internal (pemohon, manajer/approver, dan bagian pengadaan) secara *real-time* dengan vendor eksternal, memastikan transparansi alur persetujuan, efisiensi pencatatan stok dan transaksi, serta akuntabilitas dokumen pengadaan barang.

---

## 🎯 Alur Proses Pengadaan (Business Workflow)

```mermaid
flowchart TD
    A([1. Staff / Unit Kerja]) -->|Membuat Purchase Request (PR)| B{2. Approver / Manajer}
    B -->|Ditolak| A
    B -->|Disetujui| C([3. Staff Pengadaan])
    C -->|Menerbitkan Purchase Order (PO)| D([4. Vendor / Supplier])
    D -->|Konfirmasi Pesanan & Kirim Barang| C
    C -->|Penerimaan Barang / Goods Receipt (GR)| E{Kondisi Barang}
    E -->|Sesuai & Baik| F([Selesai / Masuk Inventaris])
    E -->|Rusak / Tidak Sesuai| G([Pengajuan Retur / Return])
    G -->|Tukar / Ganti Barang| D
```

### 🤝 Alur Registrasi Mandiri Vendor
1. **Pendaftaran Publik**: Calon vendor mengisi formulir identitas, kontak, rekening, serta mengunggah dokumen legalitas (SIUP, NIB, NPWP, Akta Pendirian).
2. **Verifikasi Email & Cek Status**: Calon vendor menerima nomor registrasi unik dan dapat melacak status verifikasi dokumen secara mandiri.
3. **Review oleh Super Admin**: Admin melakukan audit berkas — dapat menyetujui, meminta revisi dokumen, atau menolak registrasi.
4. **Akun Aktif**: Vendor yang disetujui otomatis mendapatkan akun resmi untuk masuk ke **Portal Vendor SiPBarang**.

---

## ✨ Fitur Utama Berdasarkan Peran (Multi-Role)

### 🛡️ 1. Super Admin
- **Manajemen Pengguna**: Pengelolaan data pengguna (tambah, edit, nonaktifkan, dan reset password).
- **Master Data**: Konfigurasi Unit Kerja (Departemen/Divisi), Kategori Barang, dan Satuan Barang (*Unit of Measure*).
- **Verifikasi Vendor Baru**: Verifikasi kelayakan dokumen pendaftaran vendor (Approve, Permintaan Revisi Dokumen, Reject).
- **Pengaturan Sistem**: Konfigurasi profil organisasi, alamat instansi, serta prefix penomoran dokumen otomatis (`PR`, `PO`, `GR`, `RET`).
- **Audit & Monitoring**: Pemantauan rekapitulasi data transaksi dan laporan menyeluruh.

### 📝 2. Staff / Unit Kerja
- **Pengajuan Permintaan Barang (Purchase Request / PR)**: Mengisi kebutuhan barang per unit kerja lengkap dengan estimasi harga dan catatan spesifikasi.
- **Tracking & Riwayat PR**: Memantau tahapan persetujuan pengajuan secara transparan (Draft, Diajukan, Disetujui, Ditolak, Diproses, Selesai).
- **Notifikasi Persetujuan**: Menerima informasi langsung saat pengajuan ditolak atau disetujui oleh manajer.

### ✍️ 3. Approver (Manajer / Kepala Bagian)
- **Review Pengajuan**: Memeriksa daftar pengajuan barang dari unit kerja terkait.
- **Keputusan Persetujuan**: Menyetujui (*Approve*) atau menolak (*Reject*) disertai catatan pertimbangan/alasan.
- **Histori Persetujuan**: Arsip digital keputusan persetujuan sebelumnya.

### 📦 4. Staff Pengadaan (Procurement)
- **Katalog Barang & Master Vendor**: Pengelolaan katalog harga acuan barang dan direktori vendor terdaftar.
- **Penerbitan Purchase Order (PO)**: Membuat PO resmi yang bersumber dari PR yang telah disetujui.
- **Cetak & Ekspor Dokumen**: Cetak langsung dan generate file dokumen PO dalam format PDF resmi.
- **Penerimaan Barang (Goods Receipt / GR)**: Memeriksa fisik dan mencatat kuantitas barang masuk (sesuai vs cacat/rusak).
- **Manajemen Retur**: Menerbitkan surat retur barang untuk klaim penggantian barang bermasalah ke pihak vendor.
- **Laporan & Ekspor Data**: Filter dan rekapitulasi laporan pengadaan berdasarkan periode, status, dan kategori.

### 🏭 5. Vendor / Supplier (Vendor Portal)
- **Portal Khusus Vendor**: Melihat daftar Purchase Order (PO) yang ditujukan ke vendor bersangkutan.
- **Konfirmasi PO**: Konfirmasi kesiapan pengiriman atau pengajuan pemberitahuan keterlambatan (*delay note*).
- **Pemberitahuan Pengiriman (*Shipping Update*)**: Memperbarui status barang yang sedang dikirim ke instansi.
- **Penyelesaian Retur**: Menanggapi dan memproses penggantian barang retur dari bagian pengadaan.

---

## 🛠️ Arsitektur & Teknologi

| Komponen | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Backend Framework** | [Laravel 12](https://laravel.com/) | PHP MVC Framework terbaru dengan performa tinggi & keamanan bawaan |
| **Frontend Adapter** | [Inertia.js v3](https://inertiajs.com/) | Monolith modern tanpa perlu membangun REST API secara manual |
| **Frontend Framework** | [Vue.js 3](https://vuejs.org/) | Single-page application reaktif dengan Composition API |
| **CSS Styling** | [Tailwind CSS v4](https://tailwindcss.com/) | Utility-first CSS framework untuk UI modern dan responsif |
| **Database** | MySQL / MariaDB | Relasional database dengan migrasi skema & seeder terstruktur |
| **PDF Generation** | [Barryvdh Laravel DomPDF](https://github.com/barryvdh/laravel-dompdf) | Template PDF dinamis untuk dokumen Purchase Order |
| **Grafik & Visualisasi** | Chart.js & Vue-ChartJS | Visualisasi ringkasan statistik dan metrik pengadaan |
| **Build Tool** | Vite 7 | Hot Module Replacement (HMR) super cepat untuk pengembangan Vue 3 |

---

## 💻 Persyaratan Sistem (Prerequisites)

Sebelum menjalankan aplikasi, pastikan perangkat Anda telah terpasang:
- **PHP** minimal versi `8.2` atau lebih tinggi
- Ekstensi PHP aktif: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`
- **Composer** versi `2.x`
- **Node.js** minimal versi `18.x` atau `20.x` & **NPM**
- **MySQL / MariaDB** (dapat menggunakan **XAMPP**, Laragon, Docker, atau MySQL Server langsung)

---

## 🚀 Panduan Instalasi & Menjalankan Proyek

### 1. Clone Repositori
```bash
git clone https://github.com/0112engguh/RPL-Pengadaan-Barang.git
cd RPL-Pengadaan-Barang
```

### 2. Pasang Dependensi Backend & Frontend
```bash
# Dependensi PHP
composer install

# Dependensi Node.js / Vue
npm install
```

### 3. Konfigurasi Environment (`.env`)
Salin file konfigurasi contoh menjadi `.env`:
```bash
# Windows Command Prompt / PowerShell
copy .env.example .env

# Atau di Linux / macOS
cp .env.example .env
```

Buka file `.env` dan sesuaikan koneksi database MySQL Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sipbarang
DB_USERNAME=root
DB_PASSWORD=
```
> **Catatan:** Pastikan database `sipbarang` telah dibuat terlebih dahulu di MySQL/phpMyAdmin sebelum menjalankan migrasi.

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Jalankan Migrasi Database & Seeder
Perintah berikut akan membuat tabel skema sekaligus mengisi data awal (akun pengguna default, master data barang, kategori, unit kerja, dan contoh transaksi):
```bash
php artisan migrate --seed
```

### 6. Hubungkan Symlink Storage
Digunakan untuk akses file bukti dokumen registrasi vendor dan lampiran:
```bash
php artisan storage:link
```

### 7. Menjalankan Aplikasi
Buka dua terminal terpisah:

**Terminal 1 (Backend Server):**
```bash
php artisan serve
```
*Aplikasi berjalan di: `http://localhost:8000` atau `http://127.0.0.1:8000`*

**Terminal 2 (Vite Hot-Reload):**
```bash
npm run dev
```

---

## 🔑 Akun Demo Pengujian (Default Seed Data)

Semua akun default menggunakan password yang sama:

> **Password default untuk semua akun:** `password`

| Role / Peran | Nama | Email Login | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Super Admin** | Super Admin | `admin@sipbarang.local` | Kontrol penuh sistem, master data, user, verifikasi vendor |
| **Staff (Unit Kerja)** | Ratna Dewi (IT Support) | `staff@sipbarang.local` | Pembuatan & tracking Purchase Request (PR) |
| **Staff (Unit Kerja 2)** | Ahmad Fauzi (Sekretariat) | `ahmad@sipbarang.local` | Pengajuan PR divisi administrasi |
| **Approver** | Sinta Wulandari | `approver@sipbarang.local` | Verifikasi, approval, & reject pengajuan PR |
| **Procurement** | Budi Santoso | `procurement@sipbarang.local` | Penerbitan PO, cetak PDF, Goods Receipt (GR), retur |
| **Vendor 1** | PT Sumber Makmur | `vendor@sipbarang.local` | Portal Vendor: konfirmasi PO & jadwal kirim barang |
| **Vendor 2** | CV Cipta Mandiri | `vendor2@sipbarang.local` | Portal Vendor: konfirmasi pesanan & respon retur |

---

## 📁 Struktur Direktori Penting

```plaintext
sipbarang/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # Controller backend (PR, PO, GR, Vendor, Retur, dll.)
│   │   └── Middleware/         # Role middleware & otentikasi
│   ├── Models/                 # Model Eloquent (User, PurchaseRequest, PurchaseOrder, dll.)
│   └── Support/                # Helper generator kode dokumen & recorder
├── database/
│   ├── migrations/             # Skema basis data lengkap
│   └── seeders/                # DatabaseSeeder (data master & demo akun)
├── resources/
│   ├── js/
│   │   ├── Components/         # Komponen UI Vue (Modal, Tabel, Navbar, Badge, dll.)
│   │   ├── Layouts/            # AppLayout untuk navigasi dashboard
│   │   └── Pages/              # Tampilan halaman Inertia.js (Admin, Staff, Approver, Procurement, Vendor)
│   └── views/                  # Blade template root (app.blade.php) & template cetak PDF
├── routes/
│   └── web.php                 # Definisi rute aplikasi & middleware role
└── public/
    └── storage                 # Link berkas upload dokumen vendor
```

---

## 📄 Lisensi & Hak Cipta

Proyek ini dikembangkan untuk keperluan akademik dan rekayasa perangkat lunak (*Software Engineering / RPL*).  
Didistribusikan di bawah lisensi terbuka [MIT License](LICENSE).
