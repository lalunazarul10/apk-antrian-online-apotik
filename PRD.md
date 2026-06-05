# Product Requirements Document (PRD)

## 1. Ringkasan Produk
Aplikasi _Antrian Apotik_ adalah sistem manajemen antrean dan penjualan obat untuk layanan apotek. Produk ini mendukung:
- pendaftaran pasien antrian
- monitoring status antrean
- tampilan data obat dan stok
- pembuatan transaksi penjualan obat
- riwayat pelayanan dan kontrol status pasien

## 2. Tujuan Produk
Meningkatkan efisiensi layanan apotek dengan: 
- mengurangi antrean manual
- mempercepat pemanggilan pasien
- menyediakan informasi stok obat secara real-time
- mencatat transaksi obat secara akurat
- memudahkan admin mengelola status pelayanan pasien

## 3. Sasaran Pengguna
1. Pasien / Pelanggan apotek
2. Petugas apoteker / admin

## 4. Fitur Utama

### 4.1 Fitur Antrian Pasien
- Halaman `GET /antrian`
- Input nama pasien dan keluhan.
- Sistem menyediakan nomor antrean otomatis dengan format `APT-XXX`.
- Nomor antrean reset setiap hari.
- Menampilkan daftar antrean aktif hari ini dengan estimasi waktu tunggu.
- Status antrean awal: `Pending`.

### 4.2 Fitur Data Obat
- Halaman `GET /data-obat`
- Menampilkan semua obat.
- Menampilkan obat yang sudah terjual.
- Obat dengan stok 0 tetap tampil.

### 4.3 Fitur Penjualan Obat
- Halaman daftar transaksi `GET /penjualan`
- Halaman form tambah transaksi `GET /penjualan/tambah`
- Proses penyimpanan transaksi `POST /penjualan/simpan`
- Validasi jumlah obat harus integer minimal 1.
- Memeriksa kecukupan stok sebelum menyimpan transaksi.
- Mengurangi stok obat dan menambah jumlah terjual setelah transaksi berhasil.

### 4.4 Fitur Riwayat dan Kontrol Status
- Halaman `GET /riwayat`
- Tampilkan semua antrean terurut terbaru.
- Aksi pemanggilan pasien `GET /riwayat/panggil/{id}` mengubah status menjadi `Diproses`.
- Aksi pelayanan selesai `GET /riwayat/selesai/{id}` mengubah status menjadi `Selesai`.
- Notifikasi status ditampilkan setelah aksi.

### 4.5 Fitur Tambahan Penjualan untuk Pasien Aktif
- Halaman pemilihan pasien aktif dan obat `GET /penjualan/tambah`
- Daftar pasien dengan status `Diproses` atau `Selesai`.
- Pilihan obat dari daftar semua obat.

## 5. User Journey

### 5.1 Pasien mengambil antrean
1. Pasien membuka halaman antrean.
2. Mengisi nama dan keluhan.
3. Sistem membuat nomor antrean dan menampilkan konfirmasi.
4. Pasien melihat estimasi waktu tunggu.

### 5.2 Admin memantau antrean
1. Admin membuka halaman riwayat.
2. Melihat daftar antrean dan status pasien.
3. Menekan tombol panggil ketika pasien siap dilayani.
4. Menandai pasien selesai setelah pelayanan selesai.

### 5.3 Petugas melakukan penjualan obat
1. Petugas membuka halaman `Tambah Penjualan`.
2. Memilih pasien aktif.
3. Memilih obat dan jumlah.
4. Sistem validasi stok.
5. Transaksi disimpan dan stok obat diperbarui.

## 6. Kebutuhan Fungsional
- Reset nomor antrean setiap hari berdasarkan tanggal `created_at`.
- Informasi estimasi waktu tunggu dihitung sebagai kelipatan 10 menit.
- Penyimpanan transaksi penjualan dengan total harga otomatis.
- Data obat dapat ditampilkan walau stok habis.
- Kontrol status antrean `Diproses` dan `Selesai`.

## 7. Kebutuhan Non-fungsional
- Berbasis Laravel/PHP.
- User interface sederhana menggunakan Blade.
- Akses cepat dan responsif untuk halaman antrian, data obat, penjualan, dan riwayat.
- Data disimpan di database melalui model Eloquent.

## 8. Asumsi dan Batasan
- Satu antrean per pasien per hari.
- Estimasi waktu tunggu statis 10 menit per pasien, bukan real-time berdasarkan durasi aktual.
- Belum ada autentikasi pengguna.
- Belum ada laporan keuangan atau laporan stok lanjutan.
- Belum ada fitur manajemen obat (tambah/ubah/hapus obat) di UI.

## 9. Area Pengembangan Selanjutnya
- Tambah autentikasi admin.
- Dashboard ringkasan stok, antrean, dan omzet.
- Laporan penjualan harian/bulanan.
- Notifikasi suara atau SMS untuk pemanggilan.
- Manajemen master data obat.
- Integrasi barcode untuk penjualan obat.

## 10. Sumber Referensi Implementasi
- `routes/web.php`
- `app/Http/Controllers/AntrianController.php`
- `app/Models/Antrian.php`
- `app/Models/Obat.php`
- `app/Models/Penjualan.php`
- `resources/views/antrian.blade.php`
- `resources/views/data_obat.blade.php`
- `resources/views/penjualan.blade.php`
- `resources/views/riwayat.blade.php`
- `resources/views/tambah_penjualan.blade.php`
