# Modul: Penjualan Tunai (Kasir)

> Status: **Aktif** · Kode: **M-SALE** · Terakhir diperbarui: 2026-11-26
> Dokumen terkait: [blueprint](blueprint.md), [master data](master-data.md), [stok](stok.md), [pembayaran](pembayaran.md)

## 1. Tujuan Bisnis & Aktor

Melayani transaksi **bayar tunai langsung** di toko: kasir memilih produk, menentukan jumlah,
memberi diskon, menerima uang bayar, lalu mencetak faktur. Transaksi langsung berstatus
`completed` (berbeda dengan checkout yang diawali status `pending`).

Aktor: **Admin** dan **Kasir**.

## 2. File Kode Sumber

| Path | Peran |
|---|---|
| `app/Http/Controllers/SaleController.php` | `index`, `create`, `store`, `show`, `destroy` (cancel) |
| `app/Models/Sale.php` | Relasi `user()`, `details()`, `payment()`; cast desimal & tanggal |
| `app/Models/SaleDetail.php` | Relasi `sale()`, `lamp()`; cast quantity & desimal |
| `database/migrations/2026_11_17_175920_create_sales_table.php` | Schema `sales` (status default `completed`) |
| `database/migrations/2026_11_17_175921_create_sale_details_table.php` | Schema `sale_details` |
| `database/seeders/LampSeeder.php` | `seedDemoSales()` — 3 invoice demo `completed` |
| `resources/views/sales/index.blade.php` | Riwayat transaksi |
| `resources/views/sales/create.blade.php` | Form kasir + JS hitung Rupiah & dynamic items |
| `resources/views/sales/show.blade.php` | Faktur siap cetak |

## 3. Route & Kontrak Endpoint

| Method | URI | Nama | Keterangan |
|---|---|---|---|
| GET | `/sales` | `sales.index` | Riwayat penjualan + paginasi (belum ada filter/pencarian) |
| GET | `/sales/create` | `sales.create` | Form transaksi baru |
| POST | `/sales` | `sales.store` | Simpan transaksi tunai |
| GET | `/sales/{sale}` | `sales.show` | Detail/faktur + cetak |
| PATCH | `/sales/{sale}/cancel` | `sales.cancel` | **Ada di route, tapi tombol belum ada di UI** (DEBT-06) |

## 4. Manual Penggunaan

### 4.1 Membuat transaksi tunai
1. Buka menu **Operasional → Penjualan**, klik **Transaksi Baru** (`/sales/create`).
2. Isi **Nama Pelanggan** (opsional).
3. Baris pertama item sudah tersedia. Pilih **Produk** dari dropdown; sistem menyimpan `data-price` dan `data-stock`.
4. Isi **Jumlah (qty)**. Klik **Tambah Produk** untuk menambah baris; klik **Hapus** pada baris untuk menghapusnya.
5. Isi **Diskon** (Rupiah) dan **Uang Bayar**. Panel kanan menampilkan **Subtotal**, **Total**, dan **Kembalian** yang dihitung otomatis (format `Intl.NumberFormat('id-ID')`).
6. Klik **Simpan Transaksi**.
7. Sistem mengarahkan ke **Faktur** (`sales.show`) yang bisa dicetak via tombol **Cetak**.

### 4.2 Melihat riwayat
1. Di `/sales`, lihat tabel: Invoice, Tanggal, Pelanggan, Total, Status badge.
2. Klik **Detail** untuk membuka faktur. Gunakan paginasi untuk halaman berikutnya.

### 4.3 Membatalkan transaksi
- Rute `sales.cancel` tersedia, tetapi **belum ada tombol** di UI (DEBT-06).
- Saat diimplementasikan, pembatalan wajib mengembalikan stok dan mencatat `StockTransaction` tipe `in` (lihat milestone M3).

> **Catatan UI (2026-11-26):** halaman mengikuti tema global `css/lumina.css` — tabel rapi
> dengan badge status lembut dan tombol aksi beraksen emas. Alur kasir tidak berubah.

## 5. Aturan Bisnis & Validasi

| Aturan | Detail |
|---|---|
| Harga | Selalu diambil dari `lamps.selling_price` di database, bukan dari request |
| Pembayaran | `payment >= total`; kembalian = `payment - total` |
| Stok | Minimal 1 item; stok cukup; dicek dengan `lockForUpdate()` |
| Mutasi stok | Pengurangan dicatat sebagai `StockTransaction` tipe `sale` |
| Nomor invoice | Unik, dibuat otomatis (`INV-...`) |
| Status awal | `completed` (langsung lunas) |
| User | `sales.user_id` = kasir yang login |
| Diskon | Tidak boleh melebihi total (divalidasi) |

## 6. UML

### 6.1 Use Case

```mermaid
flowchart LR
    K["Kasir"] --> UC1["Buat transaksi tunai"]
    K --> UC2["Lihat riwayat"]
    K --> UC3["Lihat & cetak faktur"]
    K --> UC4["Batalkan transaksi"]
    UC1 --> C["SaleController::store"]
    C --> S["Cek stok + lock"]
    S --> D[("sales, sale_details, lamps, stock_transactions")]
    UC4 --> WARN["Belum ada UI + belum restock"]
```

### 6.2 Sequence — Simpan penjualan tunai

```mermaid
sequenceDiagram
    participant K as Kasir
    participant F as Form create
    participant C as SaleController
    participant L as Lamp Model
    participant S as Sale Model
    participant T as StockTransaction
    participant D as Database

    K->>F: Pilih item, qty, diskon, uang bayar
    F->>F: calculate() hitung subtotal/total/kembalian
    F->>C: POST /sales
    C->>C: Validasi items + payment >= total
    C->>D: BEGIN + lockForUpdate tiap lampu
    C->>L: Cek stok, kurangi stok
    C->>T: Catat type=sale, before-after
    C->>S: Sale.create(status=completed, kembalian)
    C->>D: COMMIT
    C-->>K: Redirect ke sales.show (faktur)
```

### 6.3 Activity — Perhitungan kasir

```mermaid
flowchart TD
    A["Pilih produk + qty"] --> B["Ambil selling_price dari DB"]
    B --> C["Subtotal = sum(harga x qty)"]
    C --> D["Input diskon"]
    D --> E["Total = Subtotal - Diskon"]
    E --> F["Input uang bayar"]
    F --> G{"Bayar >= Total?"}
    G -->|"Tidak"| H["Error: uang tidak cukup"]
    G -->|"Ya"| I["Kembalian = Bayar - Total"]
    I --> J["Simpan transaksi + faktur"]
```

### 6.4 State & Class

```mermaid
stateDiagram-v2
    [*] --> Completed: penjualan tunai disimpan
    Completed --> Cancelled: PATCH sales.cancel (DEBT-06)
```

```mermaid
classDiagram
    class Sale {
        +string invoice_number
        +datetime sale_date
        +string customer_name
        +decimal subtotal
        +decimal discount
        +decimal total
        +decimal payment
        +decimal change
        +enum status
        +user()
        +details()
        +payment()
    }
    class SaleDetail {
        +int quantity
        +decimal price
        +decimal subtotal
        +sale()
        +lamp()
    }
    class User {
        +string name
        +enum role
    }
    Sale "1" --> "*" SaleDetail
    Sale "*" --> "1" User
    SaleDetail "*" --> "1" Lamp
```

## 7. Penanganan Error

| Kondisi | Respons |
|---|---|
| Uang bayar < total | Error validasi |
| Stok tidak cukup | Error validasi, transaksi dibatalkan |
| Item kosong / > batas | Error validasi |
| Faktur belum ada payment | Normal — penjualan tunai memang tanpa `PaymentTransaction` |

## 8. Pengujian

- `tests/Feature/LuminaManagementTest.php` — penjualan tunai mengurangi stok; dashboard mencatat pendapatan.
- `tests/Feature/LuminaManagementTest.php` — seeder membuat 3 invoice demo.

**Perlu ditambah (M3/M4):** test kembalian, test diskon melebihi total, test pembatalan + pengembalian stok.

## 9. Utang Teknis Terkait

| ID | Masalah | Milestone |
|---|---|---|
| DEBT-06 | Rute cancel ada tanpa tombol; batal belum mengembalikan stok | M3 |
| DEBT-16 | Test pembatalan sale belum ada | M3 |

## 10. Checklist Agen & Riwayat Perubahan

- [x] Membaca `agent/blueprint.md`
- [x] Manual penggunaan ditulis
- [x] UML (use case, sequence, activity, state, class) ditulis
- [x] Alur harga & kembalian diverifikasi dari controller/view

| Tanggal | Agen | Perubahan |
|---|---|---|
| 2026-11-23 | Agen dokumentasi | Dokumen awal modul M-SALE |
| 2026-11-26 | Agen | Tema global `lumina.css` diterapkan (tanpa perubahan alur) |
| 2026-12-04 | Agen dokumentasi | Audit: koreksi keterangan riwayat penjualan (hanya paginasi, tanpa filter); konfirmasi tombol batal belum ada (DEBT-06) |
