# 🚗 Website Rental Mobil - Brainstorming Fitur

## 1. Landing Page (Publik)

Halaman yang dapat diakses oleh semua pengunjung tanpa login.

### Home
- Hero Banner
- Form Pencarian Mobil
- Mobil Populer
- Promo
- Cara Menyewa
- Testimoni
- FAQ
- Tentang Kami
- Kontak
- Google Maps Lokasi Rental

### Daftar Mobil
- Menampilkan seluruh mobil
- Filter:
  - Merek
  - Kategori
  - Harga
  - Transmisi
  - Kapasitas Penumpang
  - Jenis BBM
  - Tahun
  - Dengan Sopir / Lepas Kunci
- Sorting:
  - Harga Termurah
  - Harga Tertinggi
  - Terbaru
  - Paling Populer

### Detail Mobil
- Galeri Foto
- Harga Sewa
- Status Ketersediaan
- Spesifikasi
- Fitur Mobil
- Syarat Rental
- Kalender Ketersediaan
- Tombol Booking

---

# 2. Autentikasi

### Customer
- Registrasi
- Login
- Logout
- Lupa Password
- Reset Password
- Login Google (Opsional)

---

# 3. Dashboard Customer

## Profil
- Edit Profil
- Upload KTP
- Upload SIM
- Upload Selfie (Opsional)
- Ganti Password

## Booking Saya
- Menunggu Pembayaran
- Diproses
- Berjalan
- Selesai
- Dibatalkan

## Invoice
- Lihat Invoice
- Download PDF
- Cetak Invoice

## Wishlist
- Simpan Mobil Favorit

---

# 4. Proses Booking

Alur Booking:

1. Pilih Mobil
2. Pilih Tanggal Mulai
3. Pilih Tanggal Selesai
4. Pilih Jam Pengambilan
5. Pilih Lokasi Pengambilan
6. Pilih Lokasi Pengembalian
7. Pilih Dengan Sopir / Lepas Kunci
8. Tambahkan Layanan Tambahan
9. Checkout

---

# 5. Checkout

## Data Penyewa
- Nama
- Nomor HP
- Email
- Alamat
- Catatan

## Layanan Tambahan
- Driver
- Baby Seat
- WiFi
- BBM
- Tol
- Asuransi

## Ringkasan Biaya
- Harga Rental
- Driver
- Biaya Antar
- Biaya Tambahan
- Pajak
- Diskon
- Total Pembayaran

---

# 6. Pembayaran

## Metode Pembayaran
- Transfer Bank
- QRIS
- Virtual Account
- E-Wallet
- Cash

## Fitur
- Upload Bukti Transfer
- Status Pembayaran
- Verifikasi Admin
- Invoice

### Integrasi Payment Gateway (Opsional)
- Midtrans
- Xendit

---

# 7. Tracking Booking

Status Booking

- Draft
- Menunggu Pembayaran
- Menunggu Verifikasi
- Dikonfirmasi
- Mobil Disiapkan
- Sedang Disewa
- Pengembalian
- Selesai
- Dibatalkan

---

# 8. Manajemen Mobil

## CRUD Mobil

Data Mobil
- Nama Mobil
- Plat Nomor
- Merek
- Model
- Tahun
- Warna
- Harga Sewa
- Kilometer
- Transmisi
- Kapasitas
- Jenis BBM
- Foto
- Deskripsi

## Status Mobil
- Ready
- Disewa
- Maintenance
- Servis
- Nonaktif

---

# 9. Manajemen Kategori Mobil

Contoh kategori:

- City Car
- MPV
- SUV
- Sedan
- Hatchback
- Luxury
- Pickup

---

# 10. Manajemen Driver

Data Driver
- Nama
- Nomor HP
- SIM
- Alamat
- Foto
- Tarif Driver

Status Driver
- Available
- On Trip
- Off Duty
- Cuti

---

# 11. Jadwal Rental

Kalender Booking

- Jadwal per Mobil
- Jadwal per Driver
- Mencegah Double Booking
- Kalender Bulanan

---

# 12. Manajemen Customer

Data Customer

- Profil
- KTP
- SIM
- Riwayat Rental
- Total Transaksi
- Status Blacklist

---

# 13. Pengembalian Mobil

Data Pengembalian

- Kilometer Akhir
- Kondisi BBM
- Foto Kendaraan
- Kondisi Kendaraan
- Catatan
- Denda

---

# 14. Manajemen Denda

Jenis Denda

- Terlambat
- Kerusakan
- Kekurangan BBM
- Over Kilometer
- Kehilangan Barang

Perhitungan Denda Otomatis

---

# 15. Maintenance Kendaraan

Riwayat Servis

- Ganti Oli
- Ban
- Rem
- Mesin
- Pajak
- STNK

Reminder

- Jadwal Servis
- Pajak Kendaraan
- STNK

---

# 16. Promo

Jenis Promo

- Voucher
- Diskon Persentase
- Diskon Nominal

Aturan Promo

- Minimum Transaksi
- Maksimum Diskon
- Periode Berlaku

---

# 17. Dashboard Admin

Statistik

- Total Mobil
- Mobil Tersedia
- Mobil Disewa
- Booking Hari Ini
- Pendapatan
- Customer Baru

Grafik

- Pendapatan Bulanan
- Booking Bulanan
- Mobil Terlaris

---

# 18. Laporan

Export

- PDF
- Excel

Jenis Laporan

- Laporan Booking
- Laporan Pendapatan
- Laporan Mobil
- Laporan Customer
- Laporan Driver
- Laporan Denda
- Laporan Maintenance

---

# 19. Notifikasi

Media

- Email
- WhatsApp
- SMS (Opsional)

Jenis Notifikasi

- Booking Berhasil
- Pembayaran Berhasil
- Booking Dibatalkan
- Reminder Pengembalian
- Reminder Pembayaran

---

# 20. Pengaturan Sistem

- Profil Perusahaan
- Logo
- Rekening Bank
- Pajak
- Jam Operasional
- Area Layanan
- Tarif Driver
- Tarif Overtime

---

# 21. CMS (Content Management System)

- Banner
- FAQ
- Tentang Kami
- Blog
- Testimoni
- Kontak

---

# 22. Role & Permission

## Role

- Super Admin
- Admin
- Staff Operasional
- Customer
- Driver (Opsional)

## Hak Akses

- Kelola Mobil
- Kelola Booking
- Verifikasi Pembayaran
- Kelola Customer
- Kelola Driver
- Kelola Laporan
- Kelola Pengaturan

---

# 23. Audit Log

Mencatat seluruh aktivitas pengguna.

Contoh:
- Login
- Logout
- Menambah Mobil
- Mengubah Data Mobil
- Menghapus Data
- Verifikasi Pembayaran
- Mengubah Status Booking

---

# 24. Fitur Tambahan (Nice to Have)

- Kalender Ketersediaan Real-time
- Live Chat
- Integrasi WhatsApp
- Integrasi GPS Tracking
- Rating & Review Customer
- Program Loyalitas
- Multi Cabang
- Multi Bahasa
- Multi Mata Uang
- Dynamic Pricing
- Digital Contract
- QR Code Check-in / Check-out
- AI Chatbot

---

# MVP (Minimum Viable Product)

Apabila aplikasi akan dijadikan tugas kuliah, skripsi, atau portofolio, modul berikut sudah cukup lengkap:

- Authentication
- Dashboard
- Manajemen Mobil
- Manajemen Kategori
- Manajemen Customer
- Manajemen Driver
- Booking Rental
- Pembayaran
- Pengembalian Mobil
- Perhitungan Denda
- Maintenance Kendaraan
- Dashboard Statistik
- Laporan
- Role & Permission
- Notifikasi Dasar

---

# Gambaran Alur Sistem

```text
Landing Page
      │
      ▼
 Registrasi / Login
      │
      ▼
 Pilih Mobil
      │
      ▼
 Booking
      │
      ▼
 Checkout
      │
      ▼
 Pembayaran
      │
      ▼
 Verifikasi Admin
      │
      ▼
 Mobil Disiapkan
      │
      ▼
 Masa Rental
      │
      ▼
 Pengembalian
      │
      ▼
 Perhitungan Denda (Jika Ada)
      │
      ▼
 Selesai
```