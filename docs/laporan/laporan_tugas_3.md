# 📝 LAPORAN TUGAS 3: Implementasi GraphQL API (Lighthouse)
**Aplikasi SobiKos (Sistem Booking Kos)**

---

## 1. Pendahuluan
GraphQL diimplementasikan pada **SobiKos** untuk mengatasi permasalahan *over-fetching* (mengambil data berlebih yang tidak dibutuhkan) dan *under-fetching* (keterbatasan data sehingga membutuhkan request berulang). Dengan GraphQL, klien dapat meminta data spesifik (misal hanya nama dan harga kamar saja) dalam satu kali request. Integrasi ini menggunakan package **Lighthouse GraphQL** untuk Laravel.

---

## 2. Instalasi dan Setup Environment
Dua package utama dipasang melalui Composer:
1.  **nuwave/lighthouse**: Untuk engine GraphQL server di Laravel.
2.  **mll-lab/laravel-graphiql**: Sebagai antarmuka grafis (GraphQL Playground/IDE) untuk melakukan ujicoba query dan mutation langsung di browser.

Perintah instalasi:
```bash
composer require nuwave/lighthouse
composer require mll-lab/laravel-graphiql
```

---

## 3. Implementasi Schema GraphQL
Lighthouse memproses skema secara terpusat di file [schema.graphql](file:///c:/Users/Arya%20Wijaya/sobikos/graphql/schema.graphql).

### A. Definisi Type & Direktif `@rename`
Untuk menyajikan data dalam format bahasa Indonesia ke client tanpa mengubah struktur fisik kolom database (tabel `rooms`), digunakan direktif `@rename`:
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

type BoardingHouse {
    id: ID!
    name: String!
    slug: String!
    address: String
    description: String
    kota: City @belongsTo(relation: "city")
}

type City {
    id: ID!
    name: String!
}
```

### B. Query dan Mutation
Definisi query dan mutation memetakan langsung ke model Eloquent:
*   `kamars` menggunakan direktif `@all` untuk memuat semua data kamar.
*   `kamar` menggunakan direktif `@find` dengan argumen `id` dan filter `@eq` untuk memuat satu kamar.
*   `createKamar` menggunakan direktif `@create` untuk membuat data kamar baru di database.

```graphql
type Query {
    kamars: [Kamar!]! @all(model: "App\\Models\\Room")
    kamar(id: ID! @eq): Kamar @find(model: "App\\Models\\Room")
}

type Mutation {
    createKamar(
        boarding_house_id: Int!
        name: String!
        price_per_month: Float!
        room_type: String
        square_feet: Float
        capacity: Int
        is_available: Boolean
    ): Kamar @create(model: "App\\Models\\Room")
}
```

---

## 4. Contoh Uji Coba Query & Respons JSON

### A. Query Meminta Field Tertentu (Hanya Nama Kamar & Harga)
*   **Query**:
    ```graphql
    {
        kamars {
            nama_kamar
            harga
        }
    }
    ```
*   **Respons JSON**:
    ```json
    {
        "data": {
            "kamars": [
                {
                    "nama_kamar": "Kamar 101",
                    "harga": 1200000
                }
            ]
        }
    }
    ```

### B. Query Detail Kamar dengan Relasi Kos
*   **Query**:
    ```graphql
    {
        kamar(id: 1) {
            nama_kamar
            harga
            status_tersedia
            kos {
                name
                address
            }
        }
    }
    ```
*   **Respons JSON**:
    ```json
    {
        "data": {
            "kamar": {
                "nama_kamar": "Kamar 101",
                "harga": 1200000,
                "status_tersedia": true,
                "kos": {
                    "name": "Kos Harmoni",
                    "address": "Jl. Merdeka No. 10"
                }
            }
        }
    }
    ```

---

## 5. Hasil Pengujian dan Verifikasi
*   GraphQL server berjalan sukses di endpoint `POST /graphql`.
*   GraphQL Playground (GraphiQL) berhasil diakses di browser pada alamat `/graphiql`.
*   Pengujian query terbukti menghemat pengiriman data (tidak ada data berlebih yang terkirim jika tidak dideklarasikan dalam query).
*   Direktif `@rename` sukses menghubungkan data database tanpa kendala performa.
