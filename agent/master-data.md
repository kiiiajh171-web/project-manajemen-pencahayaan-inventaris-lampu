# Modul: Master Data (Lampu, Kategori, Supplier)

> Status: **Aktif** · Kode: **M-MASTER** · Terakhir diperbarui: 2026-11-26
> Dokumen terkait: [blueprint](blueprint.md), [stok](stok.md), [penjualan](penjualan.md), [perbandingan produk](perbandingan-produk.md)

## 1. Tujuan Bisnis & Aktor

Mengelola katalog produk lampu beserta kategori dan supplier sebagai dasar seluruh transaksi
(stok, penjualan tunai, dan checkout pembayaran). Harga jual yang tersimpan di sini menjadi
sumber harga saat transaksi — harga dari form selalu diabaikan.

Aktor: **Admin** dan **Kasir** (akses penuh pada modul ini).

## 2. File Kode Sumber

| Path | Peran |
|---|---|
| `app/Http/Controllers/LampController.php` | `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`, `compare` |
| `app/Http/Controllers/CategoryController.php` | CRUD kategori + cek relasi saat hapus |
| `app/Http/Controllers/SupplierController.php` | CRUD supplier + cek relasi saat hapus |
| `app/Http/Requests/LampRequest.php` | Validasi SKU, harga, kelvin, foto |
| `app/Http/Requests/CategoryRequest.php` | Validasi nama unik |
| `app/Http/Requests/SupplierRequest.php` | Validasi nama/email/telepon |
| `app/Models/Lamp.php` | Relasi, accessor `is_low_stock`, `light_specification`, scope `lowStock`, `search` |
| `app/Models/Category.php`, `app/Models/Supplier.php` | Relasi & scope `search` |
| `database/migrations/2026_11_17_175919_create_lamps_table.php` | Schema lampu |
| `database/migrations/2026_11_22_000001_refine_lamps_schema.php` | Rename `code`→`sku`, tambah `kelvin`, FK RESTRICT |
| `database/seeders/LampSeeder.php` | 8 kategori, 3–4 supplier, 22 produk + stok awal |
| `resources/views/lamps/index.blade.php` | Daftar lampu aktif |
| `resources/views/lamp/{form,create,edit,show,compare}.blade.php` | Form & detail aktif |
| `resources/views/categories/*`, `resources/views/suppliers/*` | UI kategori & supplier |

## 3. Route & Kontrak Endpoint

| Method | URI | Nama | Keterangan |
|---|---|---|---|
| GET | `/lamps` | `lamps.index` | Daftar + filter `search`, `category_id`, `supplier_id`, `low_stock` |
| GET | `/lamps/create` | `lamp.create` | Form tambah lampu |
| POST | `/lamps` | `lamp.store` | Simpan lampu + upload foto |
| GET | `/lamps/{lamp}` | `lamp.show` | Detail + riwayat stok terbaru |
| GET | `/lamps/{lamp}/edit` | `lamp.edit` | Form edit |
| PUT | `/lamps/{lamp}` | `lamp.update` | Update data + ganti foto |
| DELETE | `/lamps/{lamp}` | `lamp.destroy` | Hapus (ditolak jika punya `saleDetails`) |
| GET/POST | `/categories`, `/categories/{id}/edit` | `categories.*` | CRUD kategori |
| GET/POST/PUT/DELETE | `/suppliers`, `/suppliers/{id}` | `suppliers.*` | CRUD supplier |

> Rute `lamp.compare` **belum terdaftar** (DEBT-01). Method `LampController::compare()` ada,
> tetapi tidak dapat diakses sampai rute ditambahkan.

## 4. Manual Penggunaan

### 4.1 Menambah lampu
1. Buka menu **Master Data → Data Lampu** (`/lamps`), klik **Tambah Lampu**.
2. Isi form (wajib bertanda `*`):
   - **SKU** — format `LED-001`, otomatis diubah ke huruf besar, harus unik.
   - **Nama Produk**, **Merk**, **Kategori**, **Jenis Lampu**.
   - **Daya (Watt)** 0–10000, **Suhu Warna (Kelvin)** 1000–12000, **Warna Cahaya**.
   - **Satuan** (default `pcs`), **Harga Beli**, **Harga Jual**, **Stok Awal**, **Stok Minimum** (default 5).
   - **Supplier** opsional (pilih "Tidak Ada" jika tidak ada).
   - **Foto** opsional: jpeg/png/webp, maks. 2MB. **Deskripsi** opsional.
3. Klik **Simpan Produk**. Jika `Harga Jual < Harga Beli` atau SKU duplikat, form menampilkan error.
4. Stok awal tercatat sebagai `StockTransaction` tipe `in` oleh seeder; melalui form, stok langsung tersimpan.

### 4.2 Mencari & memfilter lampu
1. Di halaman `/lamps`, isi kolom **Cari** (SKU, nama, merk, warna cahaya).
2. Pilih **Kategori** dan/atau **Supplier**, atau centang **Stok Menipis**.
3. Klik **Cari**. Gunakan paginasi untuk berpindah halaman.

### 4.3 Melihat detail & riwayat stok
1. Klik **Detail** pada baris lampu.
2. Halaman menampilkan 12 atribut (SKU, merk, kategori, supplier, jenis, daya, warna, kelvin, harga beli/jual, stok, minimum) dan badge **Stok Menipis / Aman**.
3. Tabel **Riwayat Stok Terbaru** menampilkan tanggal, jenis transaksi, jumlah, `stok_before → stok_after`, keterangan.

### 4.4 Mengubah & menghapus lampu
1. Klik **Edit** → ubah field → **Simpan Perubahan**. Foto lama otomatis dihapus saat foto diganti.
2. Klik **Hapus** → konfirmasi dialog. Penghapusan ditolak jika lampu sudah memiliki detail penjualan (foreign key `restrictOnDelete`).

### 4.5 Mengelola kategori & supplier
1. Menu **Master Data → Kategori** / **Supplier**.
2. Klik **Tambah**, isi modal (kategori: `name` + `description`; supplier: `name`, `company_name`, `phone`, `email`, `address`, `supplied_products`), lalu simpan.
3. **Edit** membuka halaman form tersendiri; **Hapus** dengan konfirmasi.
4. Kategori/supplier yang masih dipakai lampu tidak bisa dihapus.

### 4.6 Membandingkan produk (belum bisa dipakai)
Fitur ini direncanakan lewat halaman `lamp/compare.blade.php`, tetapi rute belum terdaftar.
Lihat [`perbandingan-produk.md`](perbandingan-produk.md) dan milestone M1.

> **Catatan UI (2026-11-26):** tabel lampu menampilkan spesifikasi `watt` dan `kelvin`
> sebagai chip `.lumina-spec`, status stok sebagai badge `.lumina-stock` (hijau = aman,
> merah = menipis), serta tombol aksi cepat Detail/Edit/Hapus dalam `.lumina-actions-cell`.
> Filter dan paginasi tidak berubah.

> **Revisi 2 (2026-11-26):** halaman ikut konsistensi tema hangat — judul memakai serif tipis
> Cormorant Garamond, sedangkan tabel, chip watt/kelvin, badge stok, dan tombol aksi tetap
> memakai Inter agar data mudah dibaca. Latar interior buram tidak dipakai di halaman internal.

## 5. Aturan Bisnis & Validasi

| Field | Aturan |
|---|---|
| SKU | Wajib, uppercase otomatis, regex format kode, unik (ignore saat edit) |
| Harga | `selling_price >= purchase_price` |
| Kelvin | 1000–12000 |
| Foto | `jpeg|png|webp`, maks. 2048 KB, disimpan di disk `public`, diakses via `asset('storage/...')` |
| Stok | `minimum_stock` default 5; `is_low_stock` jika `stock <= minimum_stock` |
| Hapus lampu | Ditolak jika `saleDetails()` tidak kosong |
| Hapus kategori/supplier | Ditolak jika `lamps()` tidak kosong |
| Pencarian | `Lamp::scopeSearch` pada `sku`, `name`, `brand`, `light_color` |

## 6. UML

> Diagram di bawah tetap berlaku; revisi tema hanya mengubah judul halaman dan gaya visual tabel.

### 6.1 Use Case

```mermaid
flowchart LR
    A["Admin / Kasir"] --> UC1["Lihat & filter katalog"]
    A --> UC2["Tambah lampu"]
    A --> UC3["Edit lampu"]
    A --> UC4["Hapus lampu"]
    A --> UC5["Lihat detail + riwayat stok"]
    A --> UC6["Kelola kategori"]
    A --> UC7["Kelola supplier"]
    UC2 --> V["LampRequest"]
    UC3 --> V
    V --> DB[("lamps, categories, suppliers")]
    UC4 --> CHK{"Punya sale detail?"}
    CHK -->|"Ya"| REJ["Tolak hapus"]
    CHK -->|"Tidak"| OK["Hapus + hapus foto"]
```

### 6.2 Sequence — Simpan lampu baru

```mermaid
sequenceDiagram
    participant U as Admin
    participant F as Form create
    participant R as LampRequest
    participant C as LampController
    participant M as Lamp Model
    participant FS as Storage public

    U->>F: Isi 17 field + pilih foto
    F->>R: POST /lamps
    R->>R: Uppercase SKU + validasi harga/kelvin/foto
    alt Validasi gagal
        R-->>F: Redirect dengan error + old input
    else Valid
        R->>C: store(data)
        C->>FS: Simpan foto (jika ada)
        C->>M: Lamp::create(...)
        M-->>C: Lamp tersimpan
        C-->>F: Redirect /lamps dengan alert sukses
    end
```

### 6.3 Activity — Penghapusan aman

```mermaid
flowchart TD
    A["Klik Hapus"] --> B["Konfirmasi dialog"]
    B --> C{"Lampu punya sale_details?"}
    C -->|"Ya"| D["Error: lampu digunakan transaksi"]
    C -->|"Tidak"| E{"Punya foto?"}
    E -->|"Ya"| F["Hapus file foto lama"]
    E -->|"Tidak"| G["Hapus record lampu"]
    F --> G
    G --> H["Alert sukses + redirect index"]
```

### 6.4 Class diagram

```mermaid
classDiagram
    class Lamp {
        +string sku
        +string name
        +string brand
        +int watt
        +int kelvin
        +decimal purchase_price
        +decimal selling_price
        +int stock
        +int minimum_stock
        +category()
        +supplier()
        +stockTransactions()
        +saleDetails()
        +scopeLowStock()
        +scopeSearch()
    }
    class Category {
        +string name
        +lamps()
    }
    class Supplier {
        +string name
        +string company_name
        +lamps()
    }
    class SaleDetail {
        +int quantity
        +decimal subtotal
    }
    class StockTransaction {
        +enum type
        +int stock_before
        +int stock_after
    }
    Category "1" --> "*" Lamp
    Supplier "0..1" --> "*" Lamp
    Lamp "1" --> "*" SaleDetail
    Lamp "1" --> "*" StockTransaction
```

## 7. Penanganan Error

| Kondisi | Pesan / Respons |
|---|---|
| SKU duplikat | Validasi unique gagal, tampil di daftar error |
| Harga jual < beli | Error validasi pada `selling_price` |
| Foto > 2MB / format salah | Error validasi pada `photo` |
| Hapus lampu terpakai | Alert error, redirect ke index |
| Foto lama tidak ditemukan | Diabaikan saat penghapusan update |

## 8. Pengujian

- `tests/Feature/LuminaManagementTest.php` — SKU uppercase & duplikat ditolak; seeder idempoten; kategori terpakai tidak bisa dihapus; penjualan tunai mengurangi stok.
- `tests/Feature/PaymentFlowTest.php` — digunakan untuk menyiapkan lampu saat checkout.

**Perlu ditambah (M1):** test upload foto, test `scopeSearch`, test edit harga, test hapus supplier terpakai.

## 9. Utang Teknis Terkait

| ID | Masalah | Milestone |
|---|---|---|
| DEBT-01 | Rute `lamp.compare` belum ada | M1 |
| DEBT-03/04 | View legacy `resources/views/lamp/{app,welcome,index,detail,login}` pakai field lama & aset 404 | M1 |
| DEBT-11 | Factory tidak mengisi field wajib `sku`/harga | M1 |

## 10. Checklist Agen & Riwayat Perubahan

- [x] Membaca `agent/blueprint.md`
- [x] Manual penggunaan ditulis
- [x] UML (use case, sequence, activity, class) ditulis
- [x] Validasi diverifikasi dari `LampRequest`

| Tanggal | Agen | Perubahan |
|---|---|---|
| 2026-11-23 | Agen dokumentasi | Dokumen awal modul M-MASTER |
| 2026-11-26 | Agen | Desain ulang tabel lampu: chip watt/kelvin, badge stok, aksi cepat |
| 2026-11-26 | Agen | Revisi 2: judul halaman serif tipis, tabel tetap Inter untuk keterbacaan |
