# Hasil pengerjaan nomor 1?5

Aplikasi Laravel 12 + MySQL untuk CRUD siswa, obat, dan kunjungan UKS.

## Menjalankan

Database lokal **jaga_kesehatan-mu_uks** sudah dibuat, migration dijalankan, dan data contoh diisi.
Koneksi menggunakan MySQL Laragon pada 127.0.0.1:3316. Database sebelumnya tidak dihapus.

Jalankan:

    php artisan serve

Buka http://127.0.0.1:8000. Halaman awal menuju /siswa.
Tampilan memakai CSS lokal sehingga tidak perlu npm run dev.

Pada instalasi baru, buat database jaga_kesehatan-mu_uks, sesuaikan .env, lalu:

    php artisan migrate --seed

Jangan gunakan migrate:fresh jika ada data yang ingin disimpan.

## Pemetaan soal

1. Studi kasus: pencatatan siswa, persediaan obat, dan kunjungan UKS.
2. Ketentuan: Laravel 12, MySQL, MVC, Eloquent, migration, seeder, validasi form.
3. Database: tabel siswa, obat, kunjungan sesuai kolom soal, termasuk created_at dan updated_at.
4. Relasi: Siswa hasMany Kunjungan; Obat hasMany Kunjungan; Kunjungan belongsTo Siswa dan Obat.
5. Fitur: tambah, tampil, ubah, hapus untuk ketiga data.

Seeder disediakan karena diwajibkan pada nomor 2. Data contoh mengikuti contoh PDF;
nomor telepon dan tanggal kedaluwarsa merupakan data latihan.

## File yang dikerjakan

### Database dan model
- database/migrations/2026_12_01_002431_create_siswas_table.php
- database/migrations/2026_12_01_002522_create_obats_table.php
- database/migrations/2026_12_01_002544_create_kunjungans_table.php
- app/Models/Siswa.php
- app/Models/Obat.php
- app/Models/Kunjungan.php
- database/seeders/DatabaseSeeder.php

Nama file migration tetap memakai akhiran lama; nama tabel di dalamnya adalah siswa,
obat, dan kunjungan, sesuai soal. Migration tambahan add_fields_to_uks_tables sudah
dihapus pada pengerjaan sebelumnya karena menduplikasi kolom.

### Alur aplikasi
- routes/web.php
- app/Http/Controllers/SiswaController.php
- app/Http/Controllers/ObatController.php
- app/Http/Controllers/KunjunganController.php

### Tampilan
- resources/views/layouts/app.blade.php (baru)
- resources/views/layouts/pagination.blade.php (baru)
- resources/views/siswa/index.blade.php
- resources/views/siswa/create.blade.php
- resources/views/siswa/edit.blade.php
- resources/views/obat/index.blade.php
- resources/views/obat/create.blade.php
- resources/views/obat/edit.blade.php
- resources/views/kunjungan/index.blade.php
- resources/views/kunjungan/create.blade.php
- resources/views/kunjungan/edit.blade.php
- public/css/uks.css (baru)
- public/js/uks.js (baru)

### Konfigurasi, validasi, dan pengujian
- .env
- .env.example
- config/app.php
- lang/id/validation.php (baru)
- tests/Feature/ExampleTest.php
- tests/Feature/UksTest.php (baru)
- PANDUAN_UKS.md (dokumen ini)

## Perilaku penting

- Kunjungan harus memilih siswa dan obat yang ada.
- Jumlah obat harus positif dan tidak boleh melebihi stok.
- Tambah kunjungan mengurangi stok; ubah mengembalikan jumlah lama dahulu;
  hapus kunjungan mengembalikan stok. Operasi dilakukan dalam transaksi database.
- Siswa/obat yang masih digunakan dalam kunjungan tidak dapat dihapus.
- Jumlah stok pada formulir obat adalah stok tersedia, bukan jumlah pembelian.
- Aplikasi lokal ini belum memakai login; login merupakan bonus di luar nomor 1?5.

## Pengujian

    php artisan test

Pengujian memakai SQLite in-memory, terpisah dari database MySQL aplikasi.
Migration dan seeder juga dijalankan pada MySQL jaga_kesehatan-mu_uks.
