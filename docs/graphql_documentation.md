# 📖 Dokumentasi GraphQL - SobiKos (Kamar)

## Endpoint

| Item     | Detail                              |
|----------|-------------------------------------|
| URL      | `http://127.0.0.1:8000/graphql`     |
| Method   | `POST`                              |
| Header   | `Content-Type: application/json`    |

## Playground (GUI)

Setelah install `mll-lab/laravel-graphiql`, akses di:

```
http://127.0.0.1:8000/graphiql
```

---

## Schema GraphQL

**Lokasi File:** `graphql/schema.graphql`

```graphql
type Kamar {
    id: ID!
    nama_kamar: String!
    harga: Float!
    tipe_kamar: String
    luas_m2: Float
    kapasitas: Int
    status_tersedia: Boolean!
    kos: BoardingHouse
}

type BoardingHouse {
    id: ID!
    name: String!
    address: String
}

type Query {
    kamars: [Kamar!]! @all(model: "App\\Models\\Room")
    kamar(id: ID! @eq): Kamar @find(model: "App\\Models\\Room")
}

type Mutation {
    createKamar(
        boarding_house_id: Int!
        nama_kamar: String!
        harga: Float!
        tipe_kamar: String
        luas_m2: Float
        kapasitas: Int
        status_tersedia: Boolean
    ): Kamar @create(model: "App\\Models\\Room")
}
```

---

## Contoh Query GraphQL

### 1. Ambil `nama_kamar` dan `harga` saja

**Query:**

```graphql
{
    kamars {
        nama_kamar
        harga
    }
}
```

**Response JSON:**

```json
{
    "data": {
        "kamars": [
            {
                "nama_kamar": "Kamar Deluxe A1",
                "harga": 1500000
            },
            {
                "nama_kamar": "Kamar Standard B2",
                "harga": 800000
            }
        ]
    }
}
```

### 2. Detail Kamar per ID (dengan relasi Kos)

**Query:**

```graphql
{
    kamar(id: 1) {
        id
        nama_kamar
        harga
        tipe_kamar
        status_tersedia
        kos {
            name
            address
        }
    }
}
```

**Response JSON:**

```json
{
    "data": {
        "kamar": {
            "id": "1",
            "nama_kamar": "Kamar Deluxe A1",
            "harga": 1500000,
            "tipe_kamar": "Deluxe",
            "status_tersedia": true,
            "kos": {
                "name": "Kos Harmoni Residence",
                "address": "Jl. Merdeka No. 10"
            }
        }
    }
}
```

### 3. Mutation — Tambah Kamar Baru

**Mutation:**

```graphql
mutation {
    createKamar(
        boarding_house_id: 1
        nama_kamar: "Kamar Baru X1"
        harga: 1200000
        tipe_kamar: "Standard"
        luas_m2: 15
        kapasitas: 1
        status_tersedia: true
    ) {
        id
        nama_kamar
        harga
    }
}
```

**Response JSON:**

```json
{
    "data": {
        "createKamar": {
            "id": "4",
            "nama_kamar": "Kamar Baru X1",
            "harga": 1200000
        }
    }
}
```

---

## Lokasi File

| File                  | Path di Laravel                  |
|-----------------------|----------------------------------|
| Schema GraphQL        | `graphql/schema.graphql`         |
| Config Lighthouse     | `config/lighthouse.php`          |
| Model (Room)          | `app/Models/Room.php`            |

## Package yang Diinstall

```bash
composer require nuwave/lighthouse
composer require mll-lab/laravel-graphiql
```
