# Modul: Perbandingan Produk (Fitur Existing — Belum Aktif)

> Status: **Backlog / Rusak** · Kode: **M-CMP** · Terakhir diperbarui: 2026-11-23
> Dokumen terkait: [blueprint](blueprint.md), [master data](master-data.md)

## 1. Tujuan Bisnis & Aktor

Membandingkan spesifikasi 2–3 lampu secara berdampingan agar kasir/admin dapat merekomendasikan
produk yang tepat (merek, daya, warna, harga, stok).

Aktor: **Admin** dan **Kasir**.

> ⚠️ **Status saat ini:** method `LampController::compare()` dan view
> `resources/views/lamp/compare.blade.php` **sudah dibuat**, tetapi **rute tidak terdaftar**.
> Akibatnya fitur tidak bisa dibuka. Lihat DEBT-01 dan milestone M1.

## 2. File Kode Sumber

| Path | Peran | Status |
|---|---|---|
| `app/Http/Controllers/LampController.php` | `compare()` — validasi `ids` min:1 max:4,Query lampu | Ada, tanpa rute |
| `resources/views/lamp/compare.blade.php` | Tabel perbandingan 10 baris spesifikasi + sidebar @auth | Ada, memanggil `route('lamp.compare')` yang belum ada |
| `resources/views/lamp/index.blade.php` | Katalog lama dengan checkbox compare & tombol **Bandingkan Produk** | Legacy, tidak aktif |
| `resources/views/lamp/welcome.blade.php` | Katalog lama dengan checkbox compare | Legacy, mengandung kode PHP mentah di baris 270 |
| `resources/views/lamps/index.blade.php` | Halaman lampu aktif (tidak ada form compare) | Aktif |
| `routes/web.php` | **Tidak ada** `Route::get('/lamps/compare', ...)` | Perlu ditambahkan (M1) |

## 3. Route & Kontrak Endpoint (Rencana)

| Method | URI | Nama | Status |
|---|---|---|---|
| GET | `/lamps/compare?ids[]=1&ids[]=2` | `lamp.compare` | **Belum terdaftar** |

Validasi controller: `ids` wajib array, minimal 1, maksimal 4.
Validasi view: minimal 2, maksimal 3 produk. **Keduanya perlu diselaraskan** di M1.

## 4. Manual Penggunaan (Setelah Diperbaiki)

### 4.1 Prasyarat
- Rute `lamp.compare` sudah ditambahkan (M1).
- Minimal 2 produk dipilih dari halaman katalog yang memiliki checkbox compare.

### 4.2 Langkah-langkah
1. Buka halaman katalog lampu yang menyediakan checkbox **Bandingkan**.
2. Centang 2–3 produk yang ingin dibandingkan.
3. Klik tombol **Bandingkan Produk**.
4. Sistem menampilkan tabel dengan baris: Merk, Jenis, Watt, Warna Cahaya, Harga Beli,
   Harga Jual, Stok, Stok Minimum, Satuan, Deskripsi — dengan satu kolom per produk.
5. Jika kurang dari 2 produk dipilih, muncul pesan "Pilih minimal 2 produk".
6. Jika lebih dari 3 dipilih, muncul pesan "Maksimal 3 produk".

### 4.3 Kondisi saat ini
Membuka tautan **Bandingkan Produk** menghasilkan error `Route [lamp.compare] not defined`.
Jangan menganggap ini bug data — ini memang utang teknis yang dijadwalkan di M1.

## 5. Aturan Bisnis & Validasi

| Aturan | Detail |
|---|---|
| Jumlah produk | 2–3 (UI); controller mengizinkan 1–4 → perlu disamakan |
| Sumber data | Hanya lampu yang `id`-nya ada di parameter `ids[]` |
| Spesifikasi | Diambil dari field aktif model (`brand`, `lamp_type`, `watt`, `kelvin`, `light_color`, `selling_price`, `stock`, dll.) |
| View legacy | Memakai field lama (`nama`, `merk`, `tipe`, `harga`) → harus dimigrasi ke field aktif |

## 6. UML (Rencana / Target M1)

### 6.1 Use Case

```mermaid
flowchart LR
    U["Admin / Kasir"] --> UC1["Pilih 2-3 produk"]
    U --> UC2["Lihat tabel perbandingan"]
    U --> UC3["Kembali ke katalog"]
    UC1 --> C["LampController::compare"]
    C --> V{"Jumlah ids valid?"}
    V -->|"Tidak"| E["Pesan error"]
    V -->|"Ya"| D[("Query lamps by ids")]
    D --> T["View lamp/compare"]
```

### 6.2 Sequence — Alur perbandingan

```mermaid
sequenceDiagram
    participant U as Admin/Kasir
    participant K as Katalog
    participant C as LampController
    participant L as Lamp Model
    participant V as View compare

    U->>K: Centang checkbox 2-3 produk
    U->>K: Klik Bandingkan Produk
    K->>C: GET /lamps/compare?ids[]=...
    C->>C: Validasi ids (1-4)
    C->>L: whereIn(id, ids)->get()
    L-->>C: Kumpulan lampu
    C->>V: Render tabel 10 baris
    V-->>U: Tabel perbandingan
```

### 6.3 Activity — Validasi jumlah produk

```mermaid
flowchart TD
    A["Terima parameter ids"] --> B{"Kosong?"}
    B -->|"Ya"| C["Error: pilih minimal 2"]
    B -->|"Tidak"| D{"Lebih dari 3?"}
    D -->|"Ya"| E["Error: maksimal 3"]
    D -->|"Tidak"| F["Ambil data lampu"]
    F --> G["Render tabel perbandingan"]
```

### 6.4 Class diagram

```mermaid
classDiagram
    class LampController {
        +compare()
    }
    class Lamp {
        +string sku
        +string brand
        +string lamp_type
        +int watt
        +int kelvin
        +decimal selling_price
        +int stock
    }
    LampController --> Lamp: whereIn ids
```

## 7. Penanganan Error

| Kondisi | Respons saat ini | Respons target (M1) |
|---|---|---|
| Rute dipanggil | `Route [lamp.compare] not defined` | 200 + tabel perbandingan |
| Kurang dari 2 produk | View menampilkan pesan | Validasi konsisten di FormRequest |
| Lebih dari 3 produk | View menampilkan pesan | Validasi konsisten di FormRequest |
| Field lama tidak ada | Error render di view legacy | Pakai field model aktif |

## 8. Pengujian

Belum ada test.

**Perlu ditambah (M1):** test rute `lamp.compare` accessible, test validasi jumlah produk, test tabel menampilkan spesifikasi yang benar.

## 9. Utang Teknis Terkait (Rencana Perbaikan M1)

| ID | Masalah | Aksi |
|---|---|---|
| DEBT-01 | Rute `lamp.compare` belum ada | Tambah `Route::get('/lamps/compare', [LampController::class, 'compare'])->name('lamp.compare')` **sebelum** `/lamps/{lamp}` |
| DEBT-04 | View compare & katalog lama pakai field model lama | Migrasi ke `sku`, `brand`, `watt`, `kelvin`, `selling_price` |
| DEBT-03 | `css/style.css` tidak ada di `public/` | Salin aset atau hapus view legacy |
| – | Guard 1–4 (controller) vs 2–3 (view) | Samakan di satu FormRequest |
| – | `welcome.blade.php:270` kode PHP mentah | Hapus view legacy |

## 10. Checklist Agen & Riwayat Perubahan

- [x] Membaca `agent/blueprint.md`
- [x] Manual penggunaan (target) ditulis
- [x] UML target ditulis
- [x] Status rusak dicatat dengan jujur (tidak ditulis seolah aktif)

| Tanggal | Agen | Perubahan |
|---|---|---|
| 2026-11-23 | Agen dokumentasi | Dokumen awal modul M-CMP (backlog) |
