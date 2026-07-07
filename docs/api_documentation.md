# 📖 Dokumentasi REST API - SobiKos (Kamar)

**Base URL:** `http://127.0.0.1:8000/api`

---

## 1. GET `/api/kamars` — Daftar Semua Kamar

Mengambil seluruh data kamar beserta informasi kos dan kota.

### Request

| Item     | Detail                         |
|----------|--------------------------------|
| Method   | `GET`                          |
| URL      | `/api/kamars`                  |
| Header   | `Accept: application/json`     |
| Auth     | Tidak perlu (Public)           |

### Query Parameter (Opsional)

| Parameter | Tipe   | Deskripsi                              |
|-----------|--------|----------------------------------------|
| `status`  | string | Filter: `tersedia` atau `penuh`        |

### Contoh Request

```bash
# Semua kamar
curl -X GET http://127.0.0.1:8000/api/kamars -H "Accept: application/json"

# Hanya kamar tersedia
curl -X GET "http://127.0.0.1:8000/api/kamars?status=tersedia" -H "Accept: application/json"
```

### Contoh Response — Berhasil (200)

```json
{
    "success": true,
    "message": "Data kamar berhasil diambil.",
    "total": 2,
    "data": [
        {
            "id": 1,
            "nama_kamar": "Kamar Deluxe A1",
            "harga": 1500000,
            "harga_format": "Rp 1.500.000",
            "tipe_kamar": "Deluxe",
            "luas_m2": 20,
            "kapasitas": 1,
            "status_tersedia": true,
            "nama_kos": "Kos Harmoni Residence",
            "alamat_kos": "Jl. Merdeka No. 10",
            "kota": "Bandung"
        },
        {
            "id": 2,
            "nama_kamar": "Kamar Standard B2",
            "harga": 800000,
            "harga_format": "Rp 800.000",
            "tipe_kamar": "Standard",
            "luas_m2": 12,
            "kapasitas": 1,
            "status_tersedia": false,
            "nama_kos": "Kos Harmoni Residence",
            "alamat_kos": "Jl. Merdeka No. 10",
            "kota": "Bandung"
        }
    ]
}
```

---

## 2. GET `/api/kamars/{id}` — Detail Satu Kamar

Mengambil detail kamar berdasarkan ID, termasuk daftar fasilitas.

### Request

| Item     | Detail                         |
|----------|--------------------------------|
| Method   | `GET`                          |
| URL      | `/api/kamars/{id}`             |
| Header   | `Accept: application/json`     |
| Auth     | Tidak perlu (Public)           |

### Contoh Request

```bash
curl -X GET http://127.0.0.1:8000/api/kamars/1 -H "Accept: application/json"
```

### Contoh Response — Berhasil (200)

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
        "nama_kos": "Kos Harmoni Residence",
        "alamat_kos": "Jl. Merdeka No. 10",
        "kota": "Bandung",
        "fasilitas": ["AC", "WiFi", "Kamar Mandi Dalam"]
    }
}
```

### Contoh Response — Gagal / Tidak Ditemukan (404)

```json
{
    "success": false,
    "message": "Kamar tidak ditemukan."
}
```

---

## 3. POST `/api/kamars` — Tambah Kamar Baru

Menambahkan data kamar baru ke dalam database.

### Request

| Item          | Detail                         |
|---------------|--------------------------------|
| Method        | `POST`                         |
| URL           | `/api/kamars`                  |
| Header        | `Accept: application/json`     |
|               | `Content-Type: application/json` |
| Auth          | Tidak perlu (Public)           |

### Body Parameter

| Parameter          | Tipe    | Wajib | Deskripsi                                     |
|--------------------|---------|-------|-----------------------------------------------|
| `boarding_house_id`| integer | ✅    | ID kos (harus ada di tabel `boarding_houses`)  |
| `nama_kamar`       | string  | ✅    | Nama kamar (maks 255 karakter)                 |
| `harga`            | numeric | ✅    | Harga per bulan (min: 0)                       |
| `tipe_kamar`       | string  | ❌    | Tipe kamar (misal: "Deluxe", "Standard")       |
| `luas_m2`          | numeric | ❌    | Luas kamar dalam m² (default: 0)               |
| `kapasitas`        | integer | ❌    | Kapasitas orang (default: 1)                   |
| `status_tersedia`  | boolean | ❌    | Status ketersediaan (default: true)            |

### Contoh Request

```bash
curl -X POST http://127.0.0.1:8000/api/kamars \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "boarding_house_id": 1,
    "nama_kamar": "Kamar VIP C3",
    "harga": 2000000,
    "tipe_kamar": "VIP",
    "luas_m2": 25,
    "kapasitas": 2,
    "status_tersedia": true
  }'
```

### Contoh Response — Berhasil (201 Created)

```json
{
    "success": true,
    "message": "Kamar berhasil ditambahkan.",
    "data": {
        "id": 3,
        "nama_kamar": "Kamar VIP C3",
        "harga": 2000000,
        "status_tersedia": true
    }
}
```

### Contoh Response — Gagal / Validasi Error (422)

```json
{
    "success": false,
    "message": "Validasi gagal. Periksa data yang dikirim.",
    "errors": {
        "nama_kamar": ["The nama kamar field is required."],
        "harga": ["The harga field is required."],
        "boarding_house_id": ["The selected boarding house id is invalid."]
    }
}
```

---

## Lokasi File

| File                        | Path di Laravel                                        |
|-----------------------------|--------------------------------------------------------|
| Routing API                 | `routes/api.php`                                       |
| Controller API              | `app/Http/Controllers/Api/KamarApiController.php`      |
| Model (Room)                | `app/Models/Room.php`                                  |
| Bootstrap (daftarkan api)   | `bootstrap/app.php`                                    |
