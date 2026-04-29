# 📋 Backlog & Issues

Berikut adalah daftar fitur dan perbaikan yang masih harus dikerjakan (Pending Issues) untuk merampungkan aplikasi Futsal Arena. Anda dapat menyalin daftar ini ke fitur GitHub Issues.

---

## 🚀 Fitur Baru (Enhancements)

### Issue #1: Dashboard Riwayat Booking untuk User
**Label:** `enhancement`, `frontend`, `user-panel`
**Deskripsi:**
User yang sudah login saat ini belum memiliki halaman khusus untuk melihat rekam jejak pesanan mereka (sejarah booking).
**Task List:**
- [ ] Buat `DashboardController` khusus untuk peran user biasa.
- [ ] Modifikasi view `resources/views/dashboard.blade.php`.
- [ ] Tampilkan tabel daftar booking user yang sedang berjalan, selesai, atau dibatalkan.
- [ ] Tambahkan tombol pintasan "Lihat Detail/Upload Bukti" di tabel tersebut.

### Issue #2: Dashboard Statistik Admin
**Label:** `enhancement`, `backend`, `admin-panel`
**Deskripsi:**
Halaman dashboard admin `/admin/dashboard` saat ini masih kosong. Admin perlu melihat metrik bisnis utama.
**Task List:**
- [ ] Buat method query untuk menghitung total pendapatan bulan ini (dari booking berstatus `confirmed`/`completed`).
- [ ] Tampilkan jumlah booking yang berstatus `pending_confirmation` (menunggu dicek).
- [ ] Tampilkan jumlah total user yang terdaftar.
- [ ] Buat UI menggunakan komponen *Card* Tailwind CSS untuk menampilkan statistik tersebut.

### Issue #3: Manajemen Pengguna oleh Admin
**Label:** `enhancement`, `admin-panel`
**Deskripsi:**
Admin belum memiliki fitur untuk mengelola data akun pelanggan/user.
**Task List:**
- [ ] Buat rute `/admin/users` dan `AdminUserController`.
- [ ] Tampilkan tabel daftar user (kolom: Nama, Email, No. WA, Status Aktif, Tanggal Daftar).
- [ ] Buat fitur untuk menonaktifkan akun user (toggle kolom `is_active`) jika melanggar aturan.

### Issue #4: Laporan Pendapatan & Export Data
**Label:** `enhancement`, `reporting`
**Deskripsi:**
Pemilik futsal membutuhkan rekap laporan pendapatan setiap akhir bulan.
**Task List:**
- [ ] Buat halaman `/admin/reports`.
- [ ] Tambahkan filter rentang tanggal (Start Date - End Date) dan status booking.
- [ ] Implementasikan library (misal: `maatwebsite/excel` atau `barryvdh/laravel-dompdf`).
- [ ] Buat tombol untuk mengunduh laporan dalam format Excel (.xlsx) atau PDF.

### Issue #5: Manajemen Tanggal Libur Nasional (Harga Khusus)
**Label:** `enhancement`, `core-logic`
**Deskripsi:**
Sistem saat ini otomatis menetapkan harga berdasarkan hari (Senin-Jumat = Weekday, Sabtu-Minggu = Weekend). Admin perlu bisa mengatur hari libur nasional (tanggal merah) di hari kerja agar menggunakan tarif Weekend.
**Task List:**
- [ ] Buat tabel `holidays` (id, date, description).
- [ ] Modifikasi method `getPriceForDate` di model `Field` agar mengecek tabel `holidays` terlebih dahulu.
- [ ] Buat antarmuka CRUD (Tambah/Hapus tanggal merah) di panel admin.

---

## 🛠️ Perbaikan & Optimasi (Maintenance & Tests)

### Issue #6: Penambahan Unit Testing (PHPUnit / Pest)
**Label:** `testing`, `backend`
**Deskripsi:**
Sistem booking rawan terkena *double booking* jika logika berubah tanpa sengaja. Perlu ada tes otomatis.
**Task List:**
- [ ] Buat test case skenario sukses membuat booking.
- [ ] Buat test case menolak booking jika slot jam berbenturan (*overlapping*).
- [ ] Buat test case untuk memastikan Artisan Command `bookings:cancel-expired` berjalan membatalkan pesanan yang telat bayar.

### Issue #7: Integrasi Nyata WhatsApp Gateway (API Fonnte)
**Label:** `integration`, `testing`
**Deskripsi:**
Sistem saat ini sudah memanggil `WhatsAppService`, namun kredensial `.env` masih kosong.
**Task List:**
- [ ] Daftarkan nomor resmi ke fonnte.com (atau provider lain).
- [ ] Masukkan `WA_API_TOKEN` ke dalam `.env` server produksi.
- [ ] Lakukan *end-to-end testing* pengiriman pesan dari aplikasi ke WhatsApp pengguna.
