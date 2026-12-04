# Modul: Dashboard & Notifikasi Global

> Status: **Aktif** · Kode: **M-DASH** · Terakhir diperbarui: 2026-11-27
> Dokumen terkait: [blueprint](blueprint.md), [autentikasi](autentikasi.md), [stok](stok.md), [pembayaran](pembayaran.md)

## 1. Tujuan Bisnis & Aktor

Memberi ringkasan kondisi bisnis secara real-time kepada Admin/Kasir segera setelah login:
katalog, stok, penjualan, pendekatan pembayaran, dan peringatan stok menipis.

Aktor: **Admin** dan **Kasir** (sudah terautentikasi).

## 2. File Kode Sumber

| Path | Peran |
|---|---|
| `app/Http/Controllers/AdminAuthController.php` | `dashboard()` — mengumpulkan 8 metrik utama, metrik pending, 12 label bulan, agregat bulanan `completed`/`pending`, dan 4 panel data |
| `app/Providers/AppServiceProvider.php` | View composer `layouts.admin` → `globalLowStockCount`, `globalLowStockLamps` |
| `resources/views/admin/dashboard.blade.php` | Kartu statistik, Chart.js, panel terbaru |
| `resources/views/layouts/admin.blade.php` | Shell sidebar/topbar + alert global (success/error/validasi/stok menipis) |
| `resources/views/components/lumina-logo.blade.php` | Logo reusable (props `href`, `showText`, `light`, `size`) |

## 3. Route & Kontrak Endpoint

| Method | URI | Nama | Akses | Keterangan |
|---|---|---|---|---|
| GET | `/admin/dashboard` | `admin.dashboard` | Auth | Halaman dashboard |

Tidak ada endpoint JSON khusus dashboard; seluruh data dirender langsung ke Blade.

## 4. Manual Penggunaan

### 4.1 Prasyarat
Login sebagai admin/kasir (lihat [`autentikasi.md`](autentikasi.md)).

### 4.2 Membaca dashboard
1. Setelah login, halaman **Dashboard** tampil. Sisi kiri adalah sidebar navigasi tanpa label grup; bagian atas memuat tombol notifikasi (lonceng) dan menu profil pengguna aktif.
2. Perhatikan **8 kartu statistik**:
   - Jenis Lampu (jumlah kategori)
   - Produk Lampu (jumlah lampu)
   - Total Stok (sum `lamps.stock`)
   - Penjualan Hari Ini (jumlah transaksi `completed` hari ini) — disertai catatan jumlah invoice `pending` hari ini bila ada
   - Pendapatan Hari Ini (sum `sales.total` `completed` hari ini) — disertai catatan nominal `pending` hari ini bila ada
   - Supplier (jumlah supplier)
   - Pembayaran Pending (jumlah `payment_transactions.status = pending`) — disertai jumlah invoice dan total nominalnya
   - Diterima Hari Ini (sum pembayaran `success` hari ini)
3. Grafik **Penjualan Bulanan** menampilkan dua garis Jan–Des dengan sumbu Y format Rupiah:
   - garis padat emas = pendapatan penjualan `completed` (`$monthlySales`);
   - garis putus-putus abu = transaksi `pending` yang menunggu verifikasi (`$pendingMonthlySales`).
4. Jika belum ada penjualan `completed` tahun ini tetapi ada transaksi `pending`, muncul keterangan: *"Belum ada penjualan selesai tahun ini. Garis putus-putus menampilkan transaksi yang menunggu pembayaran."* Dengan demikian statistik tidak tampak kosong hanya karena pembayaran belum diverifikasi.
5. Jika pustaka Chart.js gagal dimuat (mis. CDN terputus), grafik otomatis diganti tabel **Selesai** vs **Menunggu Pembayaran** per bulan. Tabel ini selalu dirender di HTML tetapi tersembunyi saat grafik aktif.
6. Panel **Stok Menipis** berisi tabel produk dengan stok `<= minimum_stock`; klik **Lihat semua** untuk masuk modul stok.
7. Panel **Produk Terbaru**, **Penjualan Terbaru**, dan **Pembayaran Terbaru** menampilkan 5 entri terakhir. Klik nomor pembayaran untuk membuka detail.
8. Tombol aksi cepat: **Checkout** → `payments.checkout`, **Tambah Lampu** → `lamp.create`, **Kelola Stok Gudang** → `stock.index`.

### 4.3 Menanggapi notifikasi stok
- Jika ada produk menipis, banner kuning muncul di semua halaman admin (disuntik view composer).
- Klik tautan pada banner untuk membuka halaman stok, lalu lakukan penambahan stok (lihat [`stok.md`](stok.md)).

### 4.4 Menyembunyikan sidebar (layar kecil)
Klik tombol `☰` di topbar untuk toggle sidebar; pada lebar <768px sidebar secara default tertutup.

> **Catatan UI (2026-11-26):** 8 kartu metrik kini memakai kelas `lumina-metric` dengan ikon
> di kanan; grafik penjualan memakai aksen emas `#D97706`; sidebar berwarna gading dengan item
> aktif kuning hangat. Label grup (Utama/Master Data/Operasional/Laporan/Sistem) dihapus dan
> jarak antargrup/antaritem dihilangkan — item Dashboard sampai Pengaturan berurutan rapat.
> Tombol toggle tetap memakai `id="sidebarToggle"` dan `☰`. Tombol Logout di bawah Pengaturan
> sudah dihapus. Di topbar, lonceng menampilkan jumlah stok menipis dari view composer;
> menu profil memuat Profil Saya dan Logout (menu Pengaturan tetap di sidebar).
> Kedua dropdown memakai Bootstrap dropdown.
>
> **Revisi 2 (2026-11-26):** wordmark LUMINA memakai serif tipis Cormorant Garamond 300;
> judul halaman dan nilai metrik mengikuti font serif yang sama agar ruang kerja terasa
> konsisten dengan kartu login. Latar interior buram hanya dipakai di halaman login;
> kanvas internal tetap `#F5F1EA` dan kartu tetap `#FFFFFF` (sesuai pilihan pengguna).

## 5. Aturan Bisnis & Validasi

| Aturan | Detail |
|---|---|
| Penjualan hari ini | Hanya `sales.status = completed` dengan `sale_date` hari ini |
| Pendapatan hari ini | Akumulasi `total` penjualan completed hari ini |
| Catatan pending hari ini | Jumlah dan nominal `sales.status = pending` dengan `sale_date` hari ini, ditampilkan sebagai informasi (tidak menambah pendapatan final) |
| Total pending | Jumlah dan nominal seluruh invoice `sales.status = pending` (always visible bila > 0) |
| Agregat bulanan | Dua koleksi `Collection<int, float>` untuk `completed` dan `pending`, kunci 1–12, dihitung dari `sale_date` tahun berjalan |
| Diterima hari ini | Akumulasi `amount` pembayaran berstatus `success` |
| Stok menipis | `stock <= minimum_stock`, dihitung global dan lokal (per halaman) |
| Notifikasi global | View composer pada `layouts.admin`, 5 produk teratas + total count |
| Paginasi | Bootstrap Five (`Paginator::useBootstrapFive()` di `AppServiceProvider`) |

## 6. UML

> Diagram di bawah tetap berlaku; revisi tema hanya mengubah tipografi judul/metrik dan aset logo.

### 6.1 Use Case

```mermaid
flowchart LR
    A["Admin / Kasir"] --> UC1["Lihat ringkasan bisnis"]
    A --> UC2["Lihat grafik penjualan selesai vs pending"]
    A --> UC3["Lihat notifikasi stok menipis"]
    A --> UC4["Akses cepat modul lain"]
    A --> UC5["Lihat nominal invoice menunggu verifikasi"]
    UC1 --> D["Dashboard Controller"]
    UC2 --> D
    UC5 --> D
    UC3 --> VC["View Composer AppServiceProvider"]
    D --> DB[("sales, lamps, payments")]
    VC --> DB
    D --> V["Blade dashboard"]
    VC --> L["layouts.admin"]
```

### 6.2 Sequence — Render dashboard + notifikasi global

```mermaid
sequenceDiagram
    participant U as Admin
    participant R as Router
    participant C as AdminAuthController
    participant M as Eloquent Models
    participant P as AppServiceProvider
    participant V as Blade Layout

    U->>R: GET /admin/dashboard
    R->>C: dashboard()
    C->>M: Hitung 8 metrik + agregat completed/pending + data terbaru
    M-->>C: Hasil agregat
    C->>V: view dashboard with data & monthlyLabels
    V->>P: render layouts.admin
    P->>M: Query lowStock lamps
    M-->>P: 5 produk + count
    P->>V: Suntik globalLowStockCount/Lamps
    V-->>U: HTML dashboard + banner stok
```

### 6.3 Activity — Alur membaca notifikasi

```mermaid
flowchart TD
    A["Buka halaman admin"] --> B{"Ada stok menipis?"}
    B -->|"Tidak"| C["Tampilkan halaman biasa"]
    B -->|"Ya"| D["Tampilkan banner kuning + daftar 5 produk"]
    D --> E["Klik tautan banner"]
    E --> F["Halaman /stock"]
    F --> G["Lakukan penambahan stok"]
    G --> H["Banner berkurang setelah refresh"]
```

### 6.4 Class diagram

```mermaid
classDiagram
    class AdminAuthController {
        +dashboard()
        -monthlyTotalsByStatus(status): Collection
    }
    class AppServiceProvider {
        +boot()
    }
    class Lamp {
        +scopeLowStock()
        +is_low_stock
    }
    class PaymentTransaction {
        +scopeStatus()
    }
    class Sale {
        +total
        +status
    }
    AdminAuthController --> Sale: statistik
    AdminAuthController --> Lamp: statistik
    AdminAuthController --> PaymentTransaction: statistik
    AppServiceProvider --> Lamp: notifikasi
```

## 7. Penanganan Error

| Kondisi | Respons |
|---|---|
| Guest membuka dashboard | Redirect ke `/admin/login` |
| Data kosong | Kartu menampilkan 0; tanpa `completed` tetapi ada `pending`, muncul keterangan dan garis putus-putus |
| Chart.js CDN gagal dimuat | `salesChartFallback` ditampilkan sebagai tabel bulanan; kartu statistik tetap tampil |

## 8. Pengujian

- `tests/Feature/LuminaManagementTest.php` — statistik dashboard & notifikasi stok menipis diverifikasi.
- `tests/Feature/PaymentFlowTest.php` — halaman dashboard branded dan metrik pembayaran pending.
- `tests/Feature/DashboardStatisticsTest.php` — 2 test: statistik pending saat belum ada penjualan selesai, dan pemisahan agregat `completed` vs `pending`.

**Perlu ditambah (M5):** test filter periode dashboard, test akurasi "Diterima Hari Ini" dengan multi-gateway.

## 9. Utang Teknis Terkait

| ID | Masalah | Milestone |
|---|---|---|
| DEBT-05 | ~~Rute `reports.stock` tidak ada tautan di sidebar~~ **Selesai 2026-11-27**: tautan sudah ada di sidebar & halaman `/reports` | ✅ Selesai |
| DEBT-15 | Tidak ada notifikasi email/queue untuk metrik kritis | M5 |
| DEBT-19 | Grafik bergantung CDN Chart.js; sudah dimitigasi dengan tabel fallback `salesChartFallback` saat pustaka gagal dimuat | ✅ Dimitigasi |

## 10. Checklist Agen & Riwayat Perubahan

- [x] Membaca `agent/blueprint.md`
- [x] Manual penggunaan ditulis
- [x] UML (use case, sequence, activity, class) ditulis
- [x] Metrik diverifikasi dari controller
- [x] Test relevan lulus (18 test pada 3 file terkait) dan Pint dijalankan
- [x] Perilaku pending didokumentasikan di manual, aturan, dan UML

| Tanggal | Agen | Perubahan |
|---|---|---|
| 2026-11-23 | Agen dokumentasi | Dokumen awal modul M-DASH |
| 2026-11-26 | Agen | Desain ulang UI dashboard & layout ruang kerja (tema `lumina.css`) |
| 2026-11-26 | Agen | Revisi 2: wordmark/judul/metrik memakai serif tipis; logo bohlam filamen |
| 2026-11-27 | Agen | Perbaikan "statistik kosong": kartu kini menampilkan invoice/nominal pending; grafik menambah garis pending + keterangan empty-state; tabel fallback saat Chart.js gagal; `DashboardStatisticsTest` (2 test) |
| 2026-12-04 | Agen dokumentasi | Audit: sinkronkan status DEBT-05 (sudah selesai 2026-11-27) |
