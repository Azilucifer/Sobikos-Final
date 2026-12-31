# SobiKos — Boarding House Booking Platform

SobiKos adalah aplikasi web pencarian dan pemesanan kos berbasis **Laravel 12** yang dilengkapi peta lokasi interaktif, **REST API**, antarmuka **GraphQL**, manajemen admin berbasis peran (RBAC), dan rangkaian pengujian otomatis (**PHPUnit** & **Selenium**).

## Fitur Utama

- **Eksplorasi & Pemesanan Kos:** Pencarian kos berdasarkan kota, kategori, dan fasilitas, detail kamar lengkap dengan galeri foto (`RoomImage`), alur booking, riwayat transaksi pengguna, serta ulasan/testimoni.
- **Peta Interaktif & Geocoding (`/map` & Mini-Map):** Integrasi **Leaflet.js** + **OpenStreetMap** dengan pencarian alamat asinkron via **Nominatim API** khusus wilayah Indonesia dan *mini-map* otomatis di setiap halaman detail kos.
- **REST API Kamar Kos:** Endpoint JSON terstandar (`GET /api/kamars`, `GET /api/kamars/{id}`, `POST /api/kamars`) dengan filter ketersediaan (`tersedia`/`penuh`), validasi input, dan respons error terstruktur (`422`).
- **GraphQL API (`/graphiql`):** Implementasi *schema-first* memakai **Lighthouse GraphQL** untuk query fleksibel entitas kamar, kos, dan kota.
- **Panel Admin & Keamanan (RBAC):** Manajemen kos, kamar, bonus/fasilitas, kota, kategori, testimoni, dan transaksi dengan proteksi middleware peran dan autentikasi Laravel Breeze.

## Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | PHP 8.2+, Laravel 12, Laravel Breeze |
| API | REST API (Laravel Controller), Lighthouse GraphQL (`nuwave/lighthouse`), GraphiQL |
| Frontend | Blade, Tailwind CSS, Vite, Leaflet.js (OpenStreetMap & Nominatim) |
| Database | MySQL / MariaDB (Eloquent ORM, Migrations & Seeders) |
| Testing | PHPUnit 11 (Feature & Security Tests), Python Selenium (`test_login.py`) |

## Menjalankan Proyek Secara Lokal

Prasyarat: PHP 8.2+, Composer, Node.js 18+, dan MySQL/MariaDB.

```bash
# 1. Pasang dependensi PHP dan frontend
composer install
npm install

# 2. Konfigurasi environment
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env`, lalu jalankan migrasi, seeder, dan build aset:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Akses aplikasi di `http://127.0.0.1:8000` dan GraphQL Playground di `http://127.0.0.1:8000/graphiql`.

## Pengujian

```bash
php artisan test
```

Cakupan pengujian meliputi autentikasi, keamanan & transaksi (`PhaseOneSecurityAndTransactionTest`), fitur inti (`PhaseTwoFeaturesTest`), UI publik & auth (`PhaseThreeUiAndAuthTest`), serta panel admin (`PhaseFourAdminUiTest`).

## Dokumentasi Tambahan

- [Walkthrough Peta, REST API & GraphQL](README_Tugas_IAE.md)
- [Dokumentasi REST API](docs/api_documentation.md)
- [Dokumentasi GraphQL](docs/graphql_documentation.md)
- [Laporan Pengujian Selenium](docs/laporan/laporan_praktikum_selenium.md)
