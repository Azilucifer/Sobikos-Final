# 📝 LAPORAN TUGAS 1: Integrasi API Peta Eksternal (Leaflet.js & Nominatim API)
**Aplikasi SobiKos (Sistem Booking Kos)**

---

## 1. Pendahuluan
Fitur peta pada aplikasi **SobiKos** dikembangkan untuk mempermudah pencari kos menemukan lokasi fisik kos secara akurat. Proyek ini mengintegrasikan library peta open-source **Leaflet.js** dengan data dari **OpenStreetMap** (OSM), serta memanfaatkan public API **Nominatim OpenStreetMap** untuk fitur pencarian alamat (geocoding) secara *realtime* dan *asynchronous*.

---

## 2. Alur Kerja Integrasi API & Geocoding
1.  **Peta Visual**: Leaflet.js bertindak sebagai *renderer* peta di sisi frontend. Tile layer peta diambil dari server OpenStreetMap (`https://tile.openstreetmap.org/{z}/{x}/{y}.png`).
2.  **Input Pengguna**: Pengguna mengetikkan alamat (misal: "Bandung", "Setiabudi Jakarta") pada kolom pencarian.
3.  **Request Asynchronous**: JavaScript melakukan HTTP Request menggunakan `fetch()` ke public API **Nominatim**.
4.  **Geocoding & Filter**: Server Nominatim memproses alamat menjadi data geografis (latitude, longitude, display name). Request ditambahkan parameter `countrycodes=id` agar data yang dikembalikan hanya cakupan wilayah Indonesia.
5.  **Render Peta**: Hasil koordinat dikirim kembali ke JavaScript, marker ditambahkan ke koordinat tersebut, dan peta diposisikan ulang ke lokasi terpilih.

---

## 3. Implementasi Teknis & File Terkait

### A. Halaman Peta Mandiri (`/map`)
Dibuat sebagai antarmuka pencarian lokasi kos di Indonesia secara bebas.
*   **File Route**: [web.php](file:///c:/Users/Arya%20Wijaya/sobikos/routes/web.php)
    ```php
    Route::get('/map', [FrontController::class, 'map'])->name('front.map');
    ```
*   **File Controller**: [FrontController.php](file:///c:/Users/Arya%20Wijaya/sobikos/app/Http/Controllers/FrontController.php)
    ```php
    public function map() {
        return view('front.map');
    }
    ```
*   **File View**: [map.blade.php](file:///c:/Users/Arya%20Wijaya/sobikos/resources/views/front/map.blade.php)
    Halaman ini merender peta interaktif dan kolom pencarian. JavaScript asinkron yang digunakan:
    ```javascript
    async function searchLocation() {
        const query = document.getElementById('searchInput').value.trim();
        const url = `https://nominatim.openstreetmap.org/search?` + new URLSearchParams({
            q: query,
            format: 'json',
            addressdetails: 1,
            limit: 8,
            countrycodes: 'id' // Membatasi pencarian khusus Indonesia 🇮🇩
        });

        const response = await fetch(url, {
            headers: { 'User-Agent': 'SobiKos/1.0' }
        });
        const data = await response.json();
        // Logika merender marker & list hasil pencarian...
    }
    ```

### B. Mini-Map di Halaman Detail Kos (`/details/{slug}`)
Berfungsi menampilkan lokasi kos secara spesifik berdasarkan data alamat kos yang terdaftar di database.
*   **File View**: [details.blade.php](file:///c:/Users/Arya%20Wijaya/sobikos/resources/views/front/details.blade.php)
*   **Mekanisme**: Saat halaman diakses, JavaScript mengambil alamat lengkap dan kota kos dari variabel Blade:
    ```javascript
    const address = @json($boardingHouse->address . ', ' . $boardingHouse->city->name . ', Indonesia');
    ```
    Data tersebut dikirim secara otomatis ke Nominatim API. Jika koordinat ditemukan, peta mini berukuran 350px akan otomatis memusatkan tampilan ke titik kos tersebut dan memasang marker popup yang berisi nama kos.

### C. Link Navigasi Navbar
*   **File View Layout**: [front.blade.php](file:///c:/Users/Arya%20Wijaya/sobikos/resources/views/layouts/front.blade.php)
    Navbar utama diperbarui dengan menambahkan navigasi "Peta Lokasi" di samping link "Beranda" untuk memudahkan akses.

---

## 4. Hasil Pengujian dan Verifikasi
*   **Peta Berhasil Dimuat**: Peta interaktif berhasil tampil dengan koordinat pusat awal Indonesia di `-2.5000, 118.0000` dengan tingkat zoom level 5.
*   **Geocoding Akurat**: Pencarian kata kunci kota (seperti "Bandung", "Jakarta") atau jalan berhasil mengembalikan daftar koordinat yang akurat.
*   **Fly-To Animation**: Fungsi `.flyTo()` di Leaflet.js berhasil menggeser peta dengan transisi halus ke titik lokasi yang dipilih, diikuti pembukaan popup detail marker.
*   **Filter Negara**: Saat mencari alamat luar negeri (misal: "Tokyo"), API Nominatim tidak mengembalikan hasil karena dibatasi oleh filter `countrycodes=id`.
