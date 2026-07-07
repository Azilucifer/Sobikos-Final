# 📝 LAPORAN TUGAS 2: Pembuatan REST API Internal (Kamar Kos)
**Aplikasi SobiKos (Sistem Booking Kos)**

---

## 1. Pendahuluan
Pengembangan REST API internal pada **SobiKos** ditujukan untuk menyediakan titik integrasi data yang aman, andal, dan modular. API ini memungkinkan aplikasi mobile, frontend eksternal, atau sistem kemitraan lainnya untuk berinteraksi langsung dengan data Kamar Kos (`rooms`) pada database SobiKos.

---

## 2. Arsitektur REST API & Skema Registrasi
Laravel 12 menggunakan pendekatan konfigurasi minimalis di `bootstrap/app.php`. Rute API telah didaftarkan agar dikenali dengan prefix `/api`.
*   **File Registrasi**: [app.php](file:///c:/Users/Arya%20Wijaya/sobikos/bootstrap/app.php)
    ```php
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php', // Registrasi rute API
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ```

---

## 3. Implementasi Rute & Controller

### A. File Routing API
Rute didefinisikan secara modular di file [api.php](file:///c:/Users/Arya%20Wijaya/sobikos/routes/api.php):
```php
use App\Http\Controllers\Api\KamarApiController;
use Illuminate\Support\Facades\Route;

Route::get('/kamars', [KamarApiController::class, 'index']);      // List Kamar
Route::get('/kamars/{id}', [KamarApiController::class, 'show']);  // Detail Kamar
Route::post('/kamars', [KamarApiController::class, 'store']);     // Tambah Kamar
```

### B. Controller API
Logika diproses di controller [KamarApiController.php](file:///c:/Users/Arya%20Wijaya/sobikos/app/Http/Controllers/Api/KamarApiController.php). Fitur yang diimplementasikan:
1.  **Aliasing Field (Nama Kolom Indonesia)**: Mengubah penamaan kolom database asli (bahasa Inggris) menjadi format bahasa Indonesia pada output JSON:
    *   `name` → `nama_kamar`
    *   `price_per_month` → `harga`
    *   `room_type` → `tipe_kamar`
    *   `square_feet` → `luas_m2`
    *   `capacity` → `kapasitas`
    *   `is_available` → `status_tersedia`
2.  **Filter Status Ketersediaan**: Parameter opsional `status` di endpoint `GET /api/kamars` untuk menyaring data:
    *   `/api/kamars?status=tersedia` -> mengembalikan kamar dengan `is_available = true`
    *   `/api/kamars?status=penuh` -> mengembalikan kamar dengan `is_available = false`
3.  **Validasi Input POST**: Melakukan validasi tipe data dan batasan nilai sebelum melakukan *insert* ke database. Jika gagal, akan mereturn error 422 dengan pesan kegagalan validasi.

---

## 4. Spesifikasi Endpoint API (Dokumentasi Ringkas)

### A. GET `/api/kamars`
*   **Method**: `GET`
*   **Response Sukses (200 OK)**:
    ```json
    {
        "success": true,
        "message": "Data kamar berhasil diambil.",
        "total": 1,
        "data": [
            {
                "id": 1,
                "nama_kamar": "Kamar 101",
                "harga": 1200000,
                "harga_format": "Rp 1.200.000",
                "status_tersedia": true,
                "nama_kos": "Kos Harmoni",
                "alamat_kos": "Jl. Merdeka No. 10",
                "kota": "Bandung"
            }
        ]
    }
    ```

### B. GET `/api/kamars/{id}`
*   **Method**: `GET`
*   **Response Sukses (200 OK)**: Menampilkan detail spesifik kamar dan array `fasilitas` (WiFi, AC, dsb).
*   **Response Gagal (404 Not Found)**: Jika ID tidak terdaftar di database.
    ```json
    {
        "success": false,
        "message": "Kamar tidak ditemukan."
    }
    ```

### C. POST `/api/kamars`
*   **Method**: `POST`
*   **Header**: `Content-Type: application/json` & `Accept: application/json`
*   **Body Parameter**:
    *   `boarding_house_id` (Integer, Required, harus ada di tabel `boarding_houses`)
    *   `nama_kamar` (String, Required)
    *   `harga` (Numeric, Required)
    *   `tipe_kamar` (String, Optional)
    *   `luas_m2` (Numeric, Optional)
    *   `kapasitas` (Integer, Optional)
    *   `status_tersedia` (Boolean, Optional)

---

## 5. Hasil Pengujian dan Verifikasi
*   Rute API berhasil dimuat dan terdaftar (diuji via perintah `php artisan route:list --path=api`).
*   Request `GET` berhasil mereturn data JSON sesuai struktur format bahasa Indonesia.
*   Request `POST` berhasil menyimpan data baru ke database (tabel `rooms`) dengan HTTP Status `201 Created`.
*   Sistem validasi berjalan dengan baik, memberikan error status `422` jika parameter wajib (seperti `harga` atau `nama_kamar`) dikirim kosong.
