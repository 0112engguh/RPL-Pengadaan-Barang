/**
 * Konten landing page SiPBarang.
 * Dipisah dari komponen supaya teks mudah diubah tanpa menyentuh markup.
 */

const IMG = '/images/illustrations';

export const illustrations = {
  office: {
    src: `${IMG}/01-procurement-office.svg`,
    alt: 'Ilustrasi kantor pengadaan: staf bekerja di laptop dengan rak barang dan papan catatan',
  },
  approval: {
    src: `${IMG}/02-checklist-approval.svg`,
    alt: 'Ilustrasi persetujuan: papan daftar periksa dengan tanda centang dan staf memegang pena',
  },
  warehouse: {
    src: `${IMG}/03-warehouse-worker.svg`,
    alt: 'Ilustrasi gudang: pekerja membawa kardus di depan rak penyimpanan',
  },
  delivery: {
    src: `${IMG}/04-delivery-logistics.svg`,
    alt: 'Ilustrasi pengiriman: truk pengantar barang dengan kardus dan pengirim yang melambai',
  },
  contract: {
    src: `${IMG}/05-contract-handshake.svg`,
    alt: 'Ilustrasi kontrak vendor: dua orang berjabat tangan dengan dokumen kontrak di atasnya',
  },
  boxes: {
    src: `${IMG}/06-stacked-boxes.svg`,
    alt: 'Ilustrasi kardus bertumpuk dan satu kardus kosong terbuka',
  },
  emptyBox: {
    src: `${IMG}/06-stacked-boxes.svg`,
    alt: 'Ilustrasi kardus kosong terbuka, siap diisi pengajuan pertama',
  },
};

export const navLinks = [
  { label: 'Alur kerja', href: '#alur' },
  { label: 'Peran', href: '#peran' },
  { label: 'Fitur', href: '#fitur' },
  { label: 'Keamanan', href: '#keamanan' },
  { label: 'FAQ', href: '#faq' },
  { label: 'Daftar Vendor', href: '/vendor-registration' },
];

/** tone: neutral | wait | ok | bad */
export const statuses = [
  { label: 'Draft', tone: 'neutral' },
  { label: 'Menunggu Persetujuan', tone: 'wait' },
  { label: 'Disetujui', tone: 'ok' },
  { label: 'Ditolak', tone: 'bad' },
  { label: 'Diproses Pengadaan', tone: 'neutral' },
  { label: 'PO Dibuat', tone: 'neutral' },
  { label: 'Menunggu Konfirmasi Vendor', tone: 'wait' },
  { label: 'Dalam Pengiriman', tone: 'neutral' },
  { label: 'Menunggu Penerimaan', tone: 'wait' },
  { label: 'Diterima Sebagian', tone: 'wait' },
  { label: 'Perlu Retur / Pengiriman Ulang', tone: 'bad' },
  { label: 'Selesai', tone: 'ok' },
];

export const phases = [
  { no: '1', title: 'Pengajuan', items: ['Draft', 'Menunggu Persetujuan', 'Disetujui', 'Ditolak'] },
  { no: '2', title: 'Pengadaan', items: ['Diproses Pengadaan', 'PO Dibuat', 'Menunggu Konfirmasi Vendor'] },
  {
    no: '3',
    title: 'Pengiriman dan penerimaan',
    items: ['Dalam Pengiriman', 'Menunggu Penerimaan', 'Diterima Sebagian'],
  },
  { no: '4', title: 'Penutup', items: ['Selesai', 'Perlu Retur / Pengiriman Ulang'] },
];

export const problems = [
  {
    title: 'Permintaan tersebar di banyak tempat',
    body: 'Kebutuhan masuk lewat chat, kertas, dan spreadsheet yang berbeda. Sulit memastikan apa yang sudah diajukan dan apa yang belum.',
  },
  {
    title: 'Keputusan tidak berjejak',
    body: 'Siapa yang menyetujui, kapan, dan atas alasan apa sering tidak tercatat, sehingga pemohon menunggu tanpa kepastian.',
  },
  {
    title: 'Barang datang, data tidak cocok',
    body: 'Jumlah dan kondisi barang yang tiba jarang dibandingkan dengan pesanan, sampai masalahnya terlambat disadari.',
  },
];

export const steps = [
  {
    no: '01',
    title: 'Ajukan dan setujui',
    body: 'Unit kerja memilih barang dari data master, mengisi jumlah dan alasan, lalu mengirim pengajuan. Approver meninjau, lalu menyetujui atau menolak dengan alasan yang bisa dibaca pemohon.',
    bullets: [
      'Nomor PR otomatis dan unik',
      'Satu pengajuan dapat memuat banyak barang',
      'Alasan penolakan wajib diisi',
      'Riwayat keputusan lengkap dengan waktu dan pengguna',
    ],
    image: illustrations.approval,
  },
  {
    no: '02',
    title: 'Pilih vendor dan buat PO',
    body: 'Staff Pengadaan membuka pengajuan yang disetujui, memilih vendor, dan mengisi harga satuan. Sistem menghitung subtotal dan total, lalu menyiapkan dokumen PO.',
    bullets: [
      'Subtotal dan total dihitung otomatis',
      'Nomor PO unik dengan referensi ke nomor PR',
      'Dokumen PO dapat dicetak atau diunduh sebagai PDF',
      'Data vendor lengkap, dengan status aktif atau nonaktif',
    ],
    image: illustrations.contract,
  },
  {
    no: '03',
    title: 'Vendor konfirmasi dan kirim',
    body: 'Vendor masuk ke portalnya sendiri, melihat PO yang ditujukan kepadanya, lalu mengkonfirmasi dan memperbarui status pengiriman. Kendala bisa disampaikan langsung di sistem.',
    bullets: [
      'Vendor hanya melihat PO miliknya',
      'Konfirmasi PO dan pembaruan status pengiriman',
      'Pelaporan kendala pengiriman',
      'Konfirmasi pengiriman ulang saat ada retur',
    ],
    image: illustrations.delivery,
  },
  {
    no: '04',
    title: 'Terima dan periksa barang',
    body: 'Barang yang tiba dicatat berdasarkan PO. Jumlah dan kondisinya dicocokkan, dan yang kurang, rusak, atau tidak sesuai masuk ke proses retur atau pengiriman ulang.',
    bullets: [
      'Kuantitas diterima dibandingkan dengan pesanan',
      'Catatan barang kurang, rusak, atau tidak sesuai',
      'Status tidak menjadi selesai sebelum pemeriksaan tuntas',
      'Riwayat penerimaan tersimpan untuk setiap PO',
    ],
    image: illustrations.warehouse,
  },
];

export const roles = [
  {
    name: 'Staff / Unit Kerja',
    dashboard:
      'Dashboard menampilkan jumlah pengajuan, yang menunggu persetujuan, yang disetujui, dan yang ditolak, plus tombol cepat untuk membuat pengajuan.',
    duties: [
      'Membuat pengajuan dari daftar barang',
      'Mengisi jumlah dan alasan kebutuhan',
      'Memantau status dan riwayat pengajuan',
      'Melihat alasan jika pengajuan ditolak',
    ],
    limit: 'Tidak dapat menyetujui pengajuannya sendiri atau membuka pengajuan unit kerja lain.',
  },
  {
    name: 'Approver / Manajer',
    dashboard:
      'Dashboard menampilkan antrean pengajuan yang perlu ditinjau, jumlah yang disetujui dan ditolak, serta aktivitas persetujuan terbaru.',
    duties: [
      'Meninjau pemohon, barang, jumlah, dan alasan',
      'Menyetujui pengajuan',
      'Menolak dengan alasan wajib dan catatan',
      'Melihat riwayat keputusan',
    ],
    limit: 'Keputusan hanya dapat diambil sesuai kewenangan yang diberikan.',
  },
  {
    name: 'Staff Pengadaan',
    dashboard:
      'Dashboard menampilkan pengajuan siap diproses, PO yang dibuat, PO yang belum dikonfirmasi vendor, dan barang yang belum diterima.',
    duties: [
      'Memproses pengajuan yang disetujui',
      'Memilih vendor, mengisi harga, dan membuat PO PDF',
      'Mencatat penerimaan dan memeriksa kesesuaian barang',
      'Mengelola retur atau pengiriman ulang',
    ],
    limit: 'Status tidak dapat ditandai selesai sebelum barang diterima dan pemeriksaan tuntas.',
  },
  {
    name: 'Vendor / Supplier',
    dashboard:
      'Dashboard menampilkan PO yang diterima, yang menunggu konfirmasi, pengiriman berjalan, dan pengiriman selesai.',
    duties: [
      'Melihat PO yang ditujukan kepadanya',
      'Mengonfirmasi PO dan memperbarui status pengiriman',
      'Menyampaikan kendala pengiriman',
      'Mengonfirmasi pengiriman ulang',
    ],
    limit: 'Hanya dapat melihat PO dan informasi yang terkait dengan vendor miliknya.',
  },
  {
    name: 'Super Admin',
    dashboard:
      'Dashboard menampilkan total pengajuan, pengadaan yang sedang diproses, total barang dan vendor, serta grafik ringkasan pengadaan.',
    duties: [
      'Mengelola akun, peran, dan unit kerja',
      'Mengelola data barang dan vendor',
      'Memantau seluruh proses pengadaan',
      'Melihat laporan keseluruhan',
    ],
    limit: 'Memiliki akses penuh, dan perubahan status penting tetap tercatat dalam jejak audit.',
  },
];

/** icon: daftar atribut "d" untuk <path>, digambar dalam viewBox 24x24 */
export const features = [
  {
    title: 'Pengajuan barang',
    body: 'Pilih banyak barang dari data master, isi jumlah dan alasan, tinjau ringkasannya, lalu kirim. Cari dan saring daftar berdasarkan status atau tanggal.',
    icon: ['M6 3h8l4 4v14H6z', 'M14 3v4h4M12 11v6M9 14h6'],
  },
  {
    title: 'Persetujuan yang tercatat',
    body: 'Approver menyetujui atau menolak dengan catatan. Waktu, pengguna, dan alasan keputusan tersimpan sebagai riwayat yang bisa ditinjau kembali.',
    icon: ['M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z', 'M8 12.5l3 3 5-6'],
  },
  {
    title: 'Purchase Order otomatis',
    body: 'Nomor PO unik, total yang dihitung sistem, dan dokumen PDF siap cetak. Vendor langsung dapat melihat PO yang ditujukan kepadanya.',
    icon: ['M6 3h8l4 4v14H6z', 'M14 3v4h4M9 12h6M9 16h6'],
  },
  {
    title: 'Penerimaan dan pemeriksaan',
    body: 'Catat jumlah yang diterima, periksa kesesuaiannya, dan tandai barang kurang atau rusak untuk diretur atau dikirim ulang oleh vendor.',
    icon: ['M3 8l9-5 9 5v9l-9 5-9-5z', 'M3 8l9 5 9-5M12 13v9'],
  },
  {
    title: 'Dashboard dan laporan',
    body: 'Dashboard berbeda untuk tiap peran, dengan angka dari data transaksi. Laporan per periode, unit kerja, dan vendor dapat diekspor ke PDF atau Excel.',
    icon: ['M4 20h16M7 16v-5M12 16V6M17 16v-8'],
  },
  {
    title: 'Data master dan akun',
    body: 'Super Admin mengelola barang, kategori, vendor, unit kerja, pengguna, dan peran dari satu tempat, tanpa menyentuh data transaksi yang sudah tercatat.',
    icon: ['M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z', 'M9 12l2 2 4-4'],
  },
];

export const securityPoints = [
  { title: 'Autentikasi aman', body: 'Login dengan email dan password yang disimpan dalam bentuk hash.' },
  { title: 'Akses per peran', body: 'Data lintas unit kerja dan lintas vendor tidak dapat dibuka tanpa izin.' },
  {
    title: 'Transisi status terkontrol',
    body: 'Perpindahan status divalidasi berdasarkan peran dan status sebelumnya.',
  },
  {
    title: 'Jejak audit',
    body: 'Keputusan dan perubahan status penting tersimpan beserta waktu dan pelakunya.',
  },
  {
    title: 'Proses atomik',
    body: 'Persetujuan, pembuatan PO, dan penerimaan barang berjalan dalam transaksi database.',
  },
  {
    title: 'Validasi di server',
    body: 'Setiap input diperiksa di backend, dengan pesan kesalahan yang jelas dan aman.',
  },
];

export const faqs = [
  {
    q: 'Apakah SiPBarang mencakup pembayaran atau akuntansi?',
    a: 'Tidak. SiPBarang berfokus pada siklus permintaan sampai penerimaan barang: pengajuan, persetujuan, vendor, Purchase Order, dan penerimaan. Modul pembayaran dan pencatatan keuangan di luar ruang lingkupnya.',
  },
  {
    q: 'Siapa saja yang bisa memakai aplikasi ini?',
    a: 'Ada lima peran: Staff/Unit Kerja, Approver/Manajer, Staff Pengadaan, Vendor/Supplier, dan Super Admin. Masing-masing mendapat navigasi, dashboard, dan tindakan yang berbeda.',
  },
  {
    q: 'Apa yang terjadi jika pengajuan ditolak?',
    a: 'Approver wajib mengisi alasan penolakan. Alasan itu dapat dilihat oleh pemohon di detail pengajuan, bersama riwayat statusnya.',
  },
  {
    q: 'Apakah vendor bisa melihat data perusahaan lain?',
    a: 'Tidak. Vendor hanya dapat melihat PO dan informasi yang terkait dengan vendor miliknya, dan pembatasan ini diterapkan di sisi server.',
  },
  {
    q: 'Bagaimana jika barang yang datang rusak atau kurang?',
    a: 'Staff Pengadaan mencatat selisih dan kondisi barang saat penerimaan. Status berubah menjadi perlu retur atau pengiriman ulang, dan vendor dapat mengonfirmasi pengiriman ulangnya. PO baru ditandai selesai setelah pemeriksaan tuntas.',
  },
  {
    q: 'Laporan apa saja yang tersedia?',
    a: 'Laporan pengajuan, persetujuan, PO, dan penerimaan barang, dengan filter periode serta rekap per unit kerja, vendor, dan status. Hasilnya dapat diekspor ke PDF atau Excel.',
  },
];
