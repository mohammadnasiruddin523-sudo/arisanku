# ArisanKu — Manajemen Arisan Digital

Aplikasi admin dan REST API untuk mengelola organisasi, kelompok, anggota, tagihan, pembayaran, jadwal, pengundian server-side, pemenang, pengeluaran, laporan, dan pengumuman.

## Menjalankan aplikasi

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Gunakan MySQL di production dengan mengubah `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`. Jalankan scheduler dengan `php artisan schedule:work` dan buat symbolic link upload melalui `php artisan storage:link`.

## Akun development

| Role | Email | Password |
|---|---|---|
| Super Admin | superadmin@arisanku.test | password |
| Ketua | ketua@arisanku.test | password |
| Bendahara | bendahara@arisanku.test | password |
| Operator | operator@arisanku.test | password |
| Anggota API | anggota@arisanku.test | password |

**Wajib mengganti semua password ketika digunakan di production.**

## Perintah penting

```bash
php artisan arisanku:generate-dues --period=2026-08
php artisan test
npm run build
```

Pengundian dilakukan di server menggunakan transaksi database, row locking, dan `random_int()`. Anggota yang belum lunas atau sudah menang pada siklus aktif otomatis dikeluarkan dari kandidat.

Dokumentasi endpoint tersedia di [docs/API.md](docs/API.md), beserta koleksi Postman di `docs/ArisanKu.postman_collection.json`.
