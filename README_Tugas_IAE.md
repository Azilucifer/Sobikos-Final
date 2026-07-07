# SobiKos - Tugas Integrasi API Map, REST API & GraphQL

SobiKos (Sistem Booking Kos) adalah aplikasi web berbasis framework Laravel 12 untuk pencarian dan pemesanan kos-kosan. Repositori ini telah dikembangkan dengan menambahkan implementasi API Peta Eksternal, REST API internal, serta antarmuka GraphQL.

---

## Fitur Utama & Walkthrough Teknis

### 1. Peta Lokasi Interaktif & Pencarian Alamat (Tugas 1)
Fitur peta interaktif untuk memudahkan pengguna mencari dan menemukan lokasi kos impian di seluruh Indonesia.

#### A. Integrasi Peta Mandiri (`/map`)
*   **Library & Engine**: Menggunakan **Leaflet.js** (CSS & JS via CDN unpkg) dan tile layer dari **OpenStreetMap** (`https://tile.openstreetmap.org/{z}/{x}/{y}.png`).
*   **Asynchronous Nominatim Geocoding**: Pencarian alamat menggunakan JavaScript `fetch` API secara async ke server Nominatim OpenStreetMap:
    ```javascript
    const url = `https://nominatim.openstreetmap.org/search?` + new URLSearchParams({
        q: query,
        format: 'json',
        addressdetails: 1,
        limit: 8,
        countrycodes: 'id' // Membatasi pencarian khusus Indonesia 🇮🇩
    });
    ```
*   **User Interface (UI/UX)**:
    *   **Panel Kiri**: Card pencarian berbasis Tailwind CSS dengan transisi responsif, visualisasi status pencarian (loading overlay), daftar hasil pencarian yang interaktif dengan micro-animations (fade-slide-up), serta tips pencarian alamat.
    *   **Panel Kanan**: Map canvas full-height dengan header bar yang menampilkan koordinat latitude/longitude secara realtime saat kursor digerakkan.
    *   **Fitur Interaktif**: Mengklik lokasi di hasil pencarian akan menjalankan fungsi `.flyTo()` dengan koordinat bersangkutan (zoom level 17, durasi transisi 1.5 detik) dan membuka popup marker secara otomatis.

#### B. Mini-Map Otomatis di Halaman Detail Kos
*   Setiap halaman detail kos (`/details/{slug}`) dilengkapi peta mini interaktif di sebelah kolom detail kos.
*   Peta mini secara otomatis mengambil alamat kos (`$boardingHouse->address`) dan kotanya (`$boardingHouse->city->name`) lalu mengirim request geocoding ke Nominatim API di background.
*   Jika alamat terdeteksi, peta mini akan langsung memusatkan koordinat dan meletakkan pin penanda lokasi kos bersangkutan.

---

### 2. REST API Kamar Kos (Tugas 2)
Penyediaan API backend internal untuk entitas Kamar yang menghasilkan format JSON standar dengan field berbahasa Indonesia.

#### A. Endpoints & Metode HTTP
1.  **Daftar Kamar (`GET /api/kamars`)**
    *   Mengambil data seluruh kamar beserta relasi kos (`boarding_house`) dan kotanya (`city`).
    *   Mendukung parameter filter status: `/api/kamars?status=tersedia` (kamar kosong) atau `/api/kamars?status=penuh` (kamar terisi).
2.  **Detail Kamar (`GET /api/kamars/{id}`)**
    *   Mengambil informasi mendetail satu kamar tertentu, lengkap dengan array fasilitas (`fasilitas`) seperti AC, WiFi, kamar mandi, dll.
3.  **Tambah Kamar (`POST /api/kamars`)**
    *   Menambahkan data kamar baru ke database dengan skema validasi request:
        ```php
        $validated = $request->validate([
            'boarding_house_id' => 'required|integer|exists:boarding_houses,id',
            'nama_kamar'        => 'required|string|max:255',
            'harga'             => 'required|numeric|min:0',
            'tipe_kamar'        => 'nullable|string|max:100',
            'luas_m2'           => 'nullable|numeric|min:0',
            'kapasitas'         => 'nullable|integer|min:1',
            'status_tersedia'   => 'nullable|boolean',
        ]);
        ```

#### B. Format JSON Response
REST API mengembalikan format JSON seragam:
*   **Response Berhasil (200 OK / 201 Created)**:
    ```json
    {
        "success": true,
        "message": "Detail kamar berhasil diambil.",
        "data": {
            "id": 1,
            "nama_kamar": "Kamar Deluxe A1",
            "harga": 1500000,
            "harga_format": "Rp 1.500.000",
            "tipe_kamar": "Deluxe",
            "luas_m2": 20,
            "kapasitas": 1,
            "status_tersedia": true,
            "nama_kos": "Kos Harmoni",
            "alamat_kos": "Jl. Merdeka No. 10",
            "kota": "Bandung",
            "fasilitas": ["AC", "WiFi"]
        }
    }
    ```
*   **Response Gagal / Validasi Error (422 Unprocessable Content)**:
    ```json
    {
        "success": false,
        "message": "Validasi gagal. Periksa data yang dikirim.",
        "errors": {
            "nama_kamar": ["The nama kamar field is required."]
        }
    }
    ```

---

### 3. Antarmuka GraphQL (Tugas 3)
Implementasi query dan mutation fleksibel menggunakan package **Lighthouse GraphQL**.

#### A. GraphQL Schema (`graphql/schema.graphql`)
Lighthouse menggunakan schema-first approach. Properti model database `Room` dimapping ke field bahasa Indonesia menggunakan direktif `@rename`:
```graphql
type Kamar {
    id: ID!
    nama_kamar: String! @rename(attribute: "name")
    harga: Float! @rename(attribute: "price_per_month")
    tipe_kamar: String @rename(attribute: "room_type")
    luas_m2: Float @rename(attribute: "square_feet")
    kapasitas: Int @rename(attribute: "capacity")
    status_tersedia: Boolean! @rename(attribute: "is_available")
    kos: BoardingHouse! @belongsTo(relation: "boardingHouse")
}
```

#### B. Contoh Operasi GraphQL di Playground (`/graphiql`)
*   **Query untuk request field `nama_kamar` dan `harga` saja**:
    ```graphql
    {
        kamars {
            nama_kamar
            harga
        }
    }
    ```
    *Respons JSON:*
    ```json
    {
        "data": {
            "kamars": [
                {
                    "nama_kamar": "Kamar Deluxe A1",
                    "harga": 1500000
                }
            ]
        }
    }
    ```
*   **Mutation untuk Menambahkan Kamar**:
    ```graphql
    mutation {
        createKamar(
            boarding_house_id: 1
            name: "Kamar GraphQL Baru"
            price_per_month: 1250000
            room_type: "VIP"
            square_feet: 18
            capacity: 1
            is_available: true
        ) {
            id
            nama_kamar
            harga
        }
    }
    ```

---

## API & GraphQL Endpoint

| Tipe | HTTP Method / Protocol | Endpoint | Keterangan |
|------|------------------------|----------|------------|
| **Public API** | `GET` (JSON) | `https://nominatim.openstreetmap.org/search` | Geocoding alamat ke koordinat (Tugas 1) |
| **REST API** | `GET` (JSON) | `/api/kamars` | Mengambil seluruh daftar kamar kos (Tugas 2) |
| **REST API** | `GET` (JSON) | `/api/kamars/{id}` | Mengambil detail satu kamar kos (Tugas 2) |
| **REST API** | `POST` (JSON) | `/api/kamars` | Menambahkan data kamar kos baru (Tugas 2) |
| **GraphQL API** | `POST` (JSON) | `/graphql` | Endpoint GraphQL API (Tugas 3) |
| **GraphQL GUI** | `GET` (HTML) | `/graphiql` | GraphQL Playground di browser (Tugas 3) |

---

## Teknologi yang Digunakan
*   **PHP 8.3** (ZTS Visual C++ 2019 x64)
*   **Laravel 12.x** (Web Framework)
*   **Tailwind CSS** (Utility-first CSS Framework)
*   **Vite 7.x** (Frontend Assets Build Tool)
*   **MySQL 8.4** (Database engine via Laragon)
*   **Leaflet.js 1.9.4** (Library JavaScript Peta)
*   **Lighthouse GraphQL 6.68** & **Laravel GraphiQL 4.1** (GraphQL server & GUI)

---

## Struktur Arsitektur
Daftar seluruh file yang diimplementasikan untuk pengerjaan tugas-tugas ini:

*   **Peta & Web (Tugas 1)**:
    *   [web.php](file:///c:/Users/Arya%20Wijaya/sobikos/routes/web.php) — Mendaftarkan route `/map`
    *   [FrontController.php](file:///c:/Users/Arya%20Wijaya/sobikos/app/Http/Controllers/FrontController.php) — Method `map()` untuk merender view peta
    *   [map.blade.php](file:///c:/Users/Arya%20Wijaya/sobikos/resources/views/front/map.blade.php) — View visualisasi peta interaktif & kolom search
    *   [details.blade.php](file:///c:/Users/Arya%20Wijaya/sobikos/resources/views/front/details.blade.php) — Menampilkan mini-map geocoding otomatis di halaman detail kos
    *   [front.blade.php](file:///c:/Users/Arya%20Wijaya/sobikos/resources/views/layouts/front.blade.php) — Menambahkan link navigasi "Peta Lokasi" di header
*   **REST API (Tugas 2)**:
    *   [api.php](file:///c:/Users/Arya%20Wijaya/sobikos/routes/api.php) — Route API `/kamars` (GET & POST)
    *   [KamarApiController.php](file:///c:/Users/Arya%20Wijaya/sobikos/app/Http/Controllers/Api/KamarApiController.php) — Controller logis yang menangani query database dan validasi data kamar
    *   [app.php](file:///c:/Users/Arya%20Wijaya/sobikos/bootstrap/app.php) — Registrasi routes api agar terbaca oleh framework Laravel 12
    *   [api_documentation.md](file:///c:/Users/Arya%20Wijaya/sobikos/docs/api_documentation.md) — Dokumentasi request/response lengkap
*   **GraphQL (Tugas 3)**:
    *   [schema.graphql](file:///c:/Users/Arya%20Wijaya/sobikos/graphql/schema.graphql) — Schema definitif tipe data, query, dan mutation
    *   [graphql_documentation.md](file:///c:/Users/Arya%20Wijaya/sobikos/docs/graphql_documentation.md) — Dokumentasi query GraphQL
*   **Database & Eloquent**:
    *   [Room.php](file:///c:/Users/Arya%20Wijaya/sobikos/app/Models/Room.php) — Model Eloquent yang memetakan tabel `rooms` di database

---

## Cara Menjalankan Aplikasi Secara Lokal

### Persyaratan Sistem
Pastikan Anda telah memasang:
*   PHP versi 8.3 atau lebih baru
*   Composer (PHP Dependency Manager)
*   Node.js & NPM
*   Laragon (atau XAMPP dengan MySQL)

### Langkah Instalasi
1.  Jalankan server **MySQL** Anda dari control panel Laragon / XAMPP.
2.  Buka terminal di direktori proyek SobiKos:
    ```bash
    cd "c:\Users\Arya Wijaya\sobikos"
    ```
3.  Instal dependensi backend PHP:
    ```bash
    composer install
    ```
4.  Buat file konfigurasi `.env`:
    ```bash
    cp .env.example .env
    ```
5.  Generate application key:
    ```bash
    php artisan key:generate
    ```
6.  Sesuaikan setelan koneksi database di berkas `.env`:
    ```ini
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=sobikos
    DB_USERNAME=root
    DB_PASSWORD=
    ```
7.  Jalankan fresh migrations dan seeders untuk mengimpor schema tabel dan data awal:
    ```bash
    php artisan migrate:fresh --seed
    ```
8.  Instal dependensi frontend (Tailwind & Vite):
    ```bash
    npm install
    ```

### Menjalankan Server Pengembangan
Buka dua window terminal/command prompt terpisah di folder proyek Anda:

*   **Terminal 1 (Laravel Development Server)**:
    ```bash
    php artisan serve
    ```
    *Akses web di:* `http://127.0.0.1:8000`
*   **Terminal 2 (Vite Server)**:
    ```bash
    npm run dev
    ```
    *Vite meng-compile aset asset styling Tailwind secara realtime.*

---

## Informasi Akun Login Admin / Owner
Aplikasi SobiKos memiliki dashboard khusus pemilik kos (Owner) untuk manajemen data.
*   **URL Login**: `http://127.0.0.1:8000/login`
*   **Username / Email**: `admin@sobikos.com`
*   **Password**: `admin123`
*   **Role**: `owner`

---

## Catatan Tambahan
*   **Koneksi Internet**: Diperlukan saat membuka halaman peta untuk merender gambar peta (Map Tiles) dan memanggil API Nominatim.
*   **Ujicoba API**: Seluruh REST API dan GraphQL dapat disimulasikan menggunakan tools seperti Postman atau Insomnia, atau langsung melalui GraphQL Playground GraphiQL bawaan aplikasi di `/graphiql`.

---

## Lisensi
Proyek ini dibuat untuk keperluan tugas akademik kelompok dan bersifat terbuka untuk dipelajari lebih lanjut.
