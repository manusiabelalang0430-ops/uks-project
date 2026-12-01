# Sistem Informasi UKS

Aplikasi web untuk mengelola siswa, persediaan obat, dan riwayat kunjungan UKS. Dibangun dengan Laravel 12 dan MySQL.

## Persiapan

1. Pasang dependency:

   ```sh
   composer install
   ```

2. Salin `.env.example` menjadi `.env`, lalu sesuaikan koneksi MySQL bila diperlukan. Database yang digunakan adalah `uks_pplg`.
3. Buat database MySQL `uks_pplg`, kemudian jalankan:

   ```sh
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```

4. Buka alamat yang ditampilkan oleh `artisan serve`.

Seeder mengisi data awal siswa dan obat sesuai soal pra-assessment.

## Struktur data

- `siswa`: nama, kelas, jurusan, jenis kelamin, dan nomor HP.
- `obat`: nama, kategori, jumlah stok, satuan, dan tanggal kadaluarsa.
- `kunjungan`: siswa, obat, tanggal kunjungan, keluhan, dan jumlah obat.

Satu siswa dapat memiliki banyak kunjungan, begitu juga satu obat dapat tercatat pada banyak kunjungan. Setiap kunjungan terhubung ke satu siswa dan satu obat.

## Fitur

- CRUD siswa, obat, dan kunjungan dengan validasi.
- Stok obat berkurang saat kunjungan dicatat dan dikembalikan saat kunjungan dihapus.
- Dashboard ringkasan serta pencarian dan filter data.
- Export data siswa, obat, dan kunjungan ke PDF atau Excel (`.xlsx`).
- Tanggal header mengikuti zona waktu WITA.
