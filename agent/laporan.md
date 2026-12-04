# Modul: Laporan Penjualan, Stok & Pembayaran

> Status: **Aktif** · Kode: **M-REPORT** · Terakhir diperbarui: 2026-11-27
> Dokumen terkait: [blueprint](blueprint.md), [penjualan](penjualan.md), [stok](stok.md), [pembayaran](pembayaran.md), [dashboard](dashboard.md)

## 1. Tujuan Bisnis & Aktor

Menyajikan ringkasan kinerja penjualan, pergerakan stok, dan penerimaan pembayaran dalam
rentang tanggal tertentu untuk pengambilan keputusan dan pencetakan laporan.

Aktor: **Admin** dan **Kasir**.

## 2. File Kode Sumber

| Path | Peran |
|---|---|
| `app/Http/Controllers/ReportController.php` | `index()` (penjualan `completed` + invoice `pending` + mutasi + terlaris), `stock()` (stok per kategori) |
| `app/Http/Controllers/PaymentController.php` | `report()` (agregasi pembayaran per status & metode) |
| `app/Models/Sale.php`, `SaleDetail.php`, `StockTransaction.php`, `PaymentTransaction.php` | Sumber data agregat |
| `resources/views/reports/index.blade.php` | Ringkasan 4 kartu, laporan penjualan `completed`, panel invoice `pending`, produk terlaris, riwayat stok |
| `resources/views/reports/stock.blade.php` | Laporan stok per kategori |
| `resources/views/payments/report.blade.php` | Laporan pembayaran |
| `resources/views/layouts/admin.blade.php` | Sidebar: tautan **Laporan Umum**, **Laporan Pembayaran**, dan **Laporan Stok** |

## 3. Route & Kontrak Endpoint

| Method | URI | Nama | Keterangan |
|---|---|---|---|
| GET | `/reports` | `reports.index` | Filter `start_date`, `end_date` |
| GET | `/reports/stock` | `reports.stock` | Laporan stok (sudah ada tautan di sidebar & halaman laporan) |
| GET | `/payments/report` | `payments.report` | Filter `start_date`, `end_date` |

## 4. Manual Penggunaan

### 4.1 Laporan penjualan
1. Buka menu **Laporan Umum** di sidebar (`/reports`).
2. Isi **Tanggal Mulai** dan **Tanggal Selesai**, lalu kirim form (GET).
3. Empat kartu ringkasan menampilkan **Transaksi Selesai**, **Pendapatan Selesai**, **Menunggu Pembayaran**, dan **Nominal Menunggu**.
4. Halaman menampilkan:
   - tabel transaksi penjualan berstatus `completed` dalam rentang;
   - panel **Produk Terlaris** (10 besar berdasarkan jumlah `quantity` & revenue) via `selectRaw`/`groupBy`;
   - tabel **Riwayat Stok** dalam rentang yang sama;
   - tabel **Transaksi Menunggu Pembayaran** berisi invoice `pending` beserta nominalnya.
5. Jika belum ada transaksi `completed` tetapi ada invoice `pending`, banner kuning menjelaskan bahwa transaksi tersebut belum dihitung sebagai pendapatan selesai. Laporan dengan demikian tidak tampak kosong.
6. Klik **Cetak Laporan** untuk membuka dialog cetak browser.
7. Tombol **Laporan Pembayaran** menuju `/payments/report`; tombol **Laporan Stok** menuju `/reports/stock`.

### 4.2 Laporan pembayaran
1. Buka `/payments/report` (atau tombol **Laporan** di halaman `/payments`).
2. Pilih rentang tanggal. Kartu menampilkan **Jumlah Transaksi**, **Pembayaran Berhasil**, dan **Periode**.
3. Ringkasan ditampilkan per **Status** (pending/success/failed/expired) dan per **Metode** (transfer/ewallet/qris/va/other).
4. Tabel transaksi periode memiliki tautan **Lihat** ke detail pembayaran.
5. Kembali ke riwayat lewat tombol **Riwayat Transaksi**.

### 4.3 Laporan stok
1. Buka **Laporan Stok** di sidebar, atau klik tombol **Laporan Stok** di halaman `/reports`.
2. Halaman menampilkan SKU, nama, kategori, stok, minimum, badge status, dan tombol **Cetak**.

> **Catatan UI (2026-11-26):** tabel laporan mengikuti tema global `css/lumina.css` —
> header abu-abu terang, baris lega, dan badge status yang tenang. Filter tanggal tidak berubah.

## 5. Aturan Bisnis & Validasi

| Aturan | Detail |
|---|---|
| Penjualan dihitung | Hanya `sales.status = completed` untuk tabel utama, kartu **Transaksi Selesai**, **Pendapatan Selesai**, dan **Produk Terlaris** |
| Invoice pending | `sales.status = pending` ditampilkan di kartu **Menunggu Pembayaran**, kartu **Nominal Menunggu**, dan tabel khusus; tidak menambah pendapatan final |
| Pembayaran dihitung | Semua status, dengan kartu khusus untuk `success` |
| Rentang | Filter `start_date`/`end_date` (format `Y-m-d`) |
| Terlaris | 10 produk dengan total kuantitas terbesar (agregat `sale_details`) |
| Mutasi stok | Diambil dari `stock_transactions` pada rentang tanggal |
| Stok per kategori | Dikelompokkan berdasarkan `category_id` |
| Cetak | `window.print()` pada sisi browser |

## 6. UML

### 6.1 Use Case

```mermaid
flowchart LR
    A["Admin / Kasir"] --> UC1["Laporan penjualan selesai"]
    A --> UC2["Laporan pembayaran"]
    A --> UC3["Laporan stok"]
    A --> UC4["Cetak laporan"]
    A --> UC5["Lihat invoice menunggu pembayaran"]
    UC1 --> C1["ReportController::index"]
    UC5 --> C1
    UC3 --> C2["ReportController::stock"]
    UC2 --> C3["PaymentController::report"]
    C1 --> DB[("sales + details + stock_transactions")]
    C2 --> DB
    C3 --> DB
    UC4 --> PR["window.print()"]
```

### 6.2 Sequence — Laporan penjualan

```mermaid
sequenceDiagram
    participant U as Admin
    participant F as Form filter
    participant C as ReportController
    participant S as Sale Model
    participant T as StockTransaction
    participant V as Blade report

    U->>F: Isi start_date & end_date
    F->>C: GET /reports
    C->>S: Query completed + details dalam rentang
    C->>S: Query pending + details dalam rentang
    C->>S: Agregat 10 produk terlaris (completed)
    C->>T: Query mutasi stok dalam rentang
    S-->>C: Data selesai, pending & terlaris
    T-->>C: Data mutasi
    C->>V: Render 4 kartu + tabel selesai/pending + panel
    V-->>U: HTML + tombol cetak
```

### 6.3 Activity — Alur filter laporan

```mermaid
flowchart TD
    A["Buka halaman laporan"] --> B["Isi rentang tanggal"]
    B --> C{"Tanggal valid?"}
    C -->|"Tidak"| D["Tampilkan data kosong / error"]
    C -->|"Ya"| E["Query agregat completed + pending"]
    E --> F{"Ada completed?"}
    F -->|"Tidak"| F1["Banner: invoice pending belum dihitung"]
    F -->|"Ya"| F2["Tampilkan tabel transaksi selesai"]
    F1 --> G["Tampilkan tabel pending + ringkasan"]
    F2 --> G
    G --> H{"Aksi"}
    H -->|"Cetak"| I["window.print()"]
    H -->|"Lihat detail"| J["Buka invoice / pembayaran"]
```

### 6.4 Class diagram

```mermaid
classDiagram
    class ReportController {
        +index()
        +stock()
    }
    class PaymentController {
        +report()
    }
    class Sale {
        +decimal total
        +enum status
    }
    class SaleDetail {
        +int quantity
        +decimal subtotal
    }
    class StockTransaction {
        +enum type
        +int stock_after
    }
    class PaymentTransaction {
        +enum status
        +enum method
        +decimal amount
    }
    ReportController --> Sale
    ReportController --> SaleDetail
    ReportController --> StockTransaction
    PaymentController --> PaymentTransaction
```

## 7. Penanganan Error

| Kondisi | Respons |
|---|---|
| Rentang kosong | Tampilkan seluruh data / tabel kosong sesuai implementasi query |
| Tanggal tidak valid | Tidak ada validasi format; query dapat menghasilkan data kosong |
| Tidak ada transaksi | Kartu 0, tabel kosong (bukan exception) |
| Ada invoice pending, belum ada `completed` | Banner kuning + tabel **Transaksi Menunggu Pembayaran**; pendapatan selesai tetap 0 |

## 8. Pengujian

- `tests/Feature/ReportStatisticsTest.php` — 2 test: invoice pending tampil saat belum ada transaksi selesai; pemisahan agregat `completed` dan `pending`. Test pertama juga memverifikasi tautan **Laporan Stok** di sidebar.

**Perlu ditambah (M5):** test filter tanggal, test agregat per status/metode pada laporan pembayaran, test produk terlaris, test ekspor (saat tersedia).

## 9. Utang Teknis Terkait

| ID | Masalah | Milestone |
|---|---|---|
| DEBT-05 | ~~`reports.stock` tidak ada tautan~~ **Selesai 2026-11-27**: tautan ditambahkan di sidebar dan halaman `/reports` | ✅ Selesai |
| DEBT-15 | Belum ada ekspor PDF/Excel & notifikasi | M5 |
| DEBT-16 | Cakupan test laporan masih terbatas pada laporan penjualan; agregat pembayaran & produk terlaris belum diuji | M5 |

## 10. Checklist Agen & Riwayat Perubahan

- [x] Membaca `agent/blueprint.md`
- [x] Manual penggunaan ditulis
- [x] UML (use case, sequence, activity, class) ditulis
- [x] Sumber data diverifikasi dari controller
- [x] Test relevan lulus (`ReportStatisticsTest`, 2 test) dan Pint dijalankan
- [x] Tautan `reports.stock` tersedia di UI

| Tanggal | Agen | Perubahan |
|---|---|---|
| 2026-11-23 | Agen dokumentasi | Dokumen awal modul M-REPORT |
| 2026-11-26 | Agen | Tema global `lumina.css` diterapkan pada tabel laporan |
| 2026-11-27 | Agen | Perbaikan "laporan hilang": 4 kartu ringkasan, tabel invoice `pending` + banner empty-state, tautan **Laporan Stok** di sidebar/halaman, `ReportStatisticsTest` (2 test); DEBT-05 selesai |
| 2026-12-04 | Agen dokumentasi | Audit: koreksi catatan tanggal tidak valid (tidak ada validasi format di controller) |
