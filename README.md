# REST API Wilayah (City dan District)

Nama : Attoriq Hadi Kusuma
NIM  : 24010110083

## Perhitungan Nomor Provinsi

Dua digit terakhir NIM: 83
Nomor provinsi = (83 mod 38) + 1 = 7 + 1 = 8
Provinsi nomor 8: Lampung (kode 18)

## Endpoint City

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/cities | Daftar kota |
| GET | /api/provinces/{province}/cities | Daftar kota di satu provinsi |
| GET | /api/cities/{city} | Detail kota |
| POST | /api/cities | Tambah kota |
| PUT/PATCH | /api/cities/{city} | Ubah kota |
| DELETE | /api/cities/{city} | Hapus kota |

## Endpoint District

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/districts | Daftar kecamatan |
| GET | /api/cities/{city}/districts | Daftar kecamatan di satu kota |
| GET | /api/districts/{district} | Detail kecamatan |
| POST | /api/districts | Tambah kecamatan |
| PUT/PATCH | /api/districts/{district} | Ubah kecamatan |
| DELETE | /api/districts/{district} | Hapus kecamatan |

## Tugas 3: JWT dan Hak Akses

### Akun uji

| Email | Password | Role |
|---|---|---|
| admin@example.com | admin123 | admin |
| operator@example.com | operator123 | operator |
| user@example.com | user123 | user |

### Tabel hak akses

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET semua endpoint provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE /api/provinces | 401 | 403 | 403 | boleh |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts | 401 | 403 | boleh | boleh |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401 | 403 | 403 | boleh |

### Endpoint restore (khusus admin)

| Method | URL | Keterangan |
|---|---|---|
| POST | /api/cities/{id}/restore | Memulihkan kota yang terhapus |
| POST | /api/districts/{id}/restore | Memulihkan kecamatan yang terhapus |

### Contoh respons restore berhasil (200)
`POST /api/cities/5/restore` dengan token admin:

{"data":{"id":5,"province_id":3,"code":"99.99","name":"Kota Uji","created_at":"2026-12-21T06:49:32.000000Z","updated_at":null}}

### Contoh respons restore ditolak (409)
`POST /api/cities/6/restore` dengan token admin, saat provinsinya sudah dihapus:

{"message":"Province is deleted."}