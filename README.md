# Single POS App

Single POS App adalah aplikasi kasir berbasis Laravel untuk operasional toko ritel, khususnya alur penjualan petshop. Sistem ini membantu kasir mencatat transaksi, mengelola shift kas, mengontrol stok barang, mengelola data member, dan memantau pendapatan melalui laporan keuangan sederhana.

## Fitur Utama

### 1. Autentikasi Kasir

- Login menggunakan pilihan pengguna aktif dan PIN.
- Dukungan role `admin` dan `user`.
- Pengguna nonaktif tidak dapat digunakan untuk login.

### 2. Modul Kasir / POS

- Menampilkan daftar produk aktif.
- Filter produk berdasarkan kategori.
- Keranjang belanja berbasis session.
- Halaman pembayaran terpisah sebelum transaksi disimpan.
- Validasi kasir harus membuka shift sebelum menyimpan transaksi.
- Cetak atau tampilkan invoice setelah transaksi berhasil.
- Riwayat transaksi per kasir, termasuk filter tanggal.

### 3. Pembayaran dan Poin Pelanggan

- Mendukung metode pembayaran aktif seperti Cash, QRIS, Transfer Bank, dan metode lain yang dapat dikonfigurasi.
- Perhitungan uang diterima dan kembalian untuk pembayaran tunai.
- Pelanggan dapat menggunakan poin untuk potongan transaksi.
- Sistem dapat memberikan poin reward berdasarkan persentase dan nilai poin yang dikonfigurasi.

### 4. Shift Kasir

- Buka kasir dengan saldo awal.
- Catat pemasukan dan pengeluaran kas selama shift berjalan.
- Tutup kasir dengan kas aktual.
- Sistem menghitung kas yang seharusnya, selisih kas, penjualan tunai, penjualan non-tunai, dan daftar item terjual.
- Tutup kasir diblokir jika keranjang masih berisi item.
- Struk shift menampilkan ringkasan shift dan produk dengan stok rendah.

### 5. Manajemen Stok Produk

- Tambah, ubah, hapus, atau nonaktifkan produk.
- Data produk mencakup kode, nama, deskripsi, harga beli, harga jual, stok, stok minimum, satuan, kategori, gambar, dan status aktif.
- Filter produk berdasarkan pencarian, stok rendah, atau status nonaktif.
- Produk yang sudah memiliki riwayat transaksi akan dinonaktifkan saat dihapus agar histori transaksi tetap aman.
- Stok produk yang dimanajemen otomatis berkurang saat transaksi disimpan.
- Jika stok tidak cukup, kekurangan dicatat sebagai pending stock deduction.

### 6. Manajemen Kategori

- Tambah, ubah, dan hapus kategori.
- Kategori memiliki nama, slug, deskripsi, warna, urutan tampil, dan status aktif.
- Produk dapat terhubung ke beberapa kategori.

### 7. Manajemen Pelanggan

- Tambah, ubah, hapus, atau nonaktifkan member.
- Data member mencakup nama, nomor telepon, alamat, tanggal lahir, poin, dan status aktif.
- Pencarian member berdasarkan nama atau nomor telepon.
- Ringkasan jumlah member aktif, nonaktif, dan total poin.
- Pelanggan yang sudah memiliki transaksi akan dinonaktifkan saat dihapus.

### 8. Manajemen Pengguna

- Tambah, ubah, hapus, atau nonaktifkan pengguna.
- Data pengguna mencakup nama, email, nomor telepon, PIN, role, dan status aktif.
- Filter pengguna berdasarkan pencarian, role, dan status.
- Pengguna yang memiliki riwayat transaksi atau shift akan dinonaktifkan saat dihapus.

### 9. Konfigurasi POS

- Atur persentase reward poin.
- Atur nilai rupiah untuk setiap 1 poin.
- Kelola metode pembayaran, termasuk urutan, status aktif, dan penanda metode tunai.

### 10. Dashboard Pendapatan

- Ringkasan pendapatan harian, bulanan, dan tahunan.
- Ringkasan pemasukan kas, pengeluaran kas, dan total bersih.
- Total pembayaran cash dan QRIS.
- Estimasi laba berdasarkan harga jual dan harga beli.
- Daftar shift dan mutasi kas terbaru.
- Produk dan kategori terlaris untuk periode tertentu.

### 11. Laporan Keuangan

- Laporan laba rugi harian.
- Neraca kas harian berdasarkan shift dan mutasi kas.
- Buku besar mutasi kas harian.
- Pagination pada buku besar untuk memudahkan pembacaan data.

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- Laravel Breeze
- Laravel Vite Plugin
- Tailwind CSS
- Alpine.js
- SweetAlert2
- Pest untuk testing
- Laravel Pint untuk formatting kode PHP

## Persyaratan

Pastikan perangkat sudah memiliki:

- PHP sesuai versi proyek
- Composer
- Node.js dan npm
- Database yang didukung Laravel, misalnya MySQL/MariaDB
- Web server lokal seperti XAMPP atau Laravel development server

## Instalasi

1. Clone atau buka folder proyek.

2. Install dependency PHP.

   ```bash
   composer install
   ```

3. Install dependency JavaScript.

   ```bash
   npm install
   ```

4. Salin file environment.

   ```bash
   cp .env.example .env
   ```

   Di Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

5. Generate application key.

   ```bash
   php artisan key:generate
   ```

6. Sesuaikan konfigurasi database pada file `.env`.

7. Jalankan migrasi dan seeder.

   ```bash
   php artisan migrate --seed
   ```

8. Buat symbolic link storage untuk gambar produk.

   ```bash
   php artisan storage:link
   ```

9. Jalankan aplikasi.

   ```bash
   composer run dev
   ```

   Alternatif manual:

   ```bash
   php artisan serve
   npm run dev
   ```

## Akun Awal Seeder

Seeder menyediakan contoh pengguna berikut:

| Role | Nama | Email | PIN |
| --- | --- | --- | --- |
| Admin | Nafri | nafri@gmail.com | 123456 |
| User | Oliver | oliver@gmail.com | 123654 |

## Alur Penggunaan Singkat

1. Login menggunakan akun aktif dan PIN.
2. Buka kasir dengan memasukkan saldo awal.
3. Pilih produk dari halaman kasir, lalu masukkan ke keranjang.
4. Lanjut ke pembayaran, pilih member bila ada, pilih metode pembayaran, dan simpan transaksi.
5. Buka invoice untuk melihat ringkasan transaksi.
6. Catat pemasukan atau pengeluaran kas jika ada mutasi selama shift.
7. Tutup kasir setelah semua transaksi selesai dan keranjang kosong.
8. Pantau pendapatan, laba rugi, neraca kas, dan buku besar dari menu pendapatan.

## Perintah Pengembangan

```bash
php artisan test --compact
vendor/bin/pint --dirty --format agent
npm run build
```

## Catatan

- File upload produk disimpan pada disk `public`.
- Route `public/storage/*` diarahkan ke Laravel agar file upload dapat tetap dilayani oleh aplikasi.
- Jika perubahan tampilan belum muncul, jalankan `npm run dev`, `npm run build`, atau `composer run dev`.
