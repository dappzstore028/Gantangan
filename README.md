# Gantangan

Aplikasi web manajemen **lomba burung berkicau**: dari pendaftaran peserta, pembagian nomor gantangan, penilaian oleh juri, sampai papan skor otomatis per kelas. Dibuat dengan **Laravel 13** sebagai personal project.

> *Gantangan* adalah tiang tempat sangkar burung digantung saat lomba. Setiap burung peserta mendapat satu nomor gantangan.

## Mengapa tema ini

Penjurian lomba kicau masih banyak dicatat manual di kertas, sehingga rekap lambat dan rawan salah hitung. Gantangan menggantinya dengan alur digital yang jelas untuk tiga peran: admin (panitia), juri, dan peserta.

## Fitur utama

- **Tiga peran dengan hak akses berbeda**: admin, juri, peserta (middleware `role`).
- **Autentikasi**: daftar, masuk, keluar, pembatasan percobaan login (throttle).
- **Manajemen lomba (admin)**: buat, ubah, hapus lomba lengkap dengan koordinat lokasi.
- **Kelas burung (admin)**: tambah dan hapus kelas (Murai Batu, Lovebird, dan lainnya).
- **Pendaftaran burung (peserta)**: daftar sebelum batas waktu, batalkan selama masih menunggu.
- **Persetujuan panitia (admin)**: setujui atau tolak; nomor gantangan dibagikan berurutan otomatis.
- **Penilaian juri**: skor 1-100 untuk suara, irama, durasi, dan gaya dengan bobot 30/30/20/20. Nilai dapat diperbarui.
- **Papan skor publik**: peringkat per kelas berdasarkan rata-rata skor semua juri.
- **Peta lokasi lomba** dengan Leaflet dan OpenStreetMap.
- **Penutupan pendaftaran otomatis** lewat Scheduler.

## Konsep Laravel yang diterapkan

| Konsep | Penerapan |
| --- | --- |
| Routing | Route group, named route, route model binding, `resource`, `whereNumber` |
| Controller | Controller biasa, invokable (`HomeController`), dan namespace `Admin` |
| Model & Eloquent ORM | Relasi `hasMany`/`belongsTo`, scope `approved()`, `withAvg`, `withCount`, `updateOrCreate` |
| Migration | 5 migration dengan foreign key, unique constraint komposit |
| Seeder & Factory | Data demo lengkap dan factory untuk pengujian |
| Blade | Layout, `@extends`, `@push`/`@stack`, `@forelse`, `@error`, `@selected` |
| Validasi | `FormRequest` (`StoreEventRequest`, `StoreRegistrationRequest`, `StoreScoreRequest`), aturan `Rule::unique` dan `Rule::enum`, pesan kustom |
| Autentikasi | `Auth::attempt`, regenerasi sesi, logout aman, middleware `auth` dan `guest` |
| Middleware | `EnsureUserHasRole` (alias `role`), `throttle` |
| Database transaction | Pemberian nomor gantangan di `DB::transaction` |

## Teknologi tambahan (di luar materi kelas)

- **PHP Backed Enum** (`Role`, `EventStatus`, `RegistrationStatus`) dengan casting Eloquent.
- **Service class** (`LeaderboardService`) untuk memisahkan logika peringkat dari controller.
- **Artisan command kustom** `gantangan:close-registrations` dan **Task Scheduling**.
- **Automated feature testing** dengan PHPUnit (`tests/Feature`).
- **Leaflet + OpenStreetMap** untuk peta lokasi.
- **Tailwind CSS (CDN)** dan Google Fonts untuk antarmuka.

## Teknologi

Laravel 13, PHP 8.3+, SQLite (bawaan, bisa diganti MySQL), Blade, Tailwind CSS, Leaflet.

## Struktur database

```mermaid
erDiagram
    users ||--o{ registrations : "mendaftar"
    users ||--o{ scores : "menilai (juri)"
    events ||--o{ registrations : "memiliki"
    bird_classes ||--o{ registrations : "kelas"
    registrations ||--o{ scores : "dinilai"

    users { id id PK  string name  string email  string role }
    events { id id PK  string name  string location  datetime held_at  datetime registration_deadline  string status }
    bird_classes { id id PK  string name }
    registrations { id id PK  id event_id FK  id user_id FK  id bird_class_id FK  string bird_name  string status  int gantangan_number }
    scores { id id PK  id registration_id FK  id judge_id FK  int suara  int irama  int durasi  int gaya  decimal total }
```

## Alur penggunaan

1. Admin membuat kelas burung dan lomba.
2. Peserta mendaftarkan burung sebelum batas pendaftaran.
3. Admin menyetujui pendaftaran dan sistem memberi nomor gantangan.
4. Setelah batas pendaftaran lewat, lomba otomatis masuk tahap **penjurian** (atau admin mengubahnya manual).
5. Juri memberi skor untuk setiap burung yang disetujui.
6. Papan skor menampilkan peringkat per kelas.

## Instalasi

Prasyarat: PHP 8.3+, Composer, dan ekstensi PHP `sqlite3` (atau database lain).

```bash
git clone https://github.com/dappzstore028/Gantangan.git
cd Gantangan
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://localhost:8000`.

### Akun demo (hasil seeder, kata sandi `password`)

| Peran | Email |
| --- | --- |
| Admin | `admin@gantangan.test` |
| Juri | `juri1@gantangan.test`, `juri2@gantangan.test` |
| Peserta | `harun@gantangan.test`, `sari@gantangan.test`, `dedi@gantangan.test` |

Seeder membuat satu lomba berstatus pendaftaran dibuka dan satu lomba berstatus penjurian yang sudah berisi peserta.

### Scheduler

Untuk penutupan pendaftaran otomatis, jalankan di server:

```bash
php artisan schedule:work          # saat pengembangan
# * * * * * php /path/ke/artisan schedule:run   # cron di produksi
```

### Menjalankan pengujian

```bash
php artisan test
```

## Catatan

- Koneksi internet dibutuhkan di browser untuk memuat Tailwind (CDN), font, dan peta.
- File `.env` tidak ikut repository.
- Admin dan juri dibuat lewat seeder; pendaftaran publik selalu menjadi peserta.

## Referensi

- Dokumentasi resmi Laravel: https://laravel.com/docs
- Leaflet: https://leafletjs.com
