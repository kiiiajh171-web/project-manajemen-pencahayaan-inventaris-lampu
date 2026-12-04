# BLUEPRINT SISTEM LUMINA — Sumber Kebenaran Agen

> **Versi:** 2.2 · **Diperbarui:** 2026-12-04 · **Status:** Living document
> **Lokasi:** `agent/blueprint.md` · **Pemilik:** Tim Pengdevelopment / Agen AI
>
> Dokumen ini adalah **sumber kebenaran tunggal** untuk memahami proses bisnis, arsitektur,
> alur kerja, utang teknis, dan milestone sistem. Setiap agen **wajib** membacanya sebelum
> mengerjakan apa pun di repositori ini.

---

## 0. KONTRAK AGEN (WAJIB)

### 0.1 Aturan emas

| # | Aturan | Konsekuensi |
|---|---|---|
| A1 | **Baca `agent/blueprint.md` lebih dulu**, sebelum membaca kode atau menulis perubahan. | Tanpa ini, agen dianggap tidak patuh SOP. |
| A2 | **Baca juga `agent/{nama_modul}.md`** yang terkait dengan pekerjaan. Jika belum ada, buat terlebih dahulu dari template di §9. | Dokumen modul adalah kontrak perilaku modul. |
| A3 | Setiap agen yang melakukan pekerjaan **wajib membuat atau memperbarui manual penggunaan + UML** di `agent/{nama_modul}.md`. | Pekerjaan belum selesai tanpa dokumentasi ini. |
| A4 | Gunakan **nama file modul** persis sesuai tabel pemetaan di §2.3 (kebab-case, `.md`, huruf kecil). | Menghindari duplikasi dokumen. |
| A5 | Jika perubahan memengaruhi proses bisnis lintas modul, **perbarui juga blueprint ini** (Diagram BP, state, milestone, atau utang teknis). | Blueprint harus selalu sinkron dengan kode. |
| A6 | Dilarang menghapus/menimpa bagian dokumentasi yang sudah ada tanpa alasan yang dicantumkan di "Riwayat Perubahan". | Menjaga jejak keputusan. |
| A7 | Ikuti konvensi kode yang sudah dipakai (lihat `AGENTS.md` / `CLAUDE.md` dan skill terkait). Konsistensi > teori. | Menghindari refactor tak perlu. |
| A8 | Setiap perubahan kode wajib disertai test relevan (`php artisan test --compact <path>`), lalu jalankan `vendor/bin/pint --dirty --format agent` untuk file PHP. | Definition of Done §8. |
| A9 | Jangan mengubah dependency tanpa persetujuan; jangan membuat migrate/model baru tanpa persetujuan (kecuali diminta). | Stabilitas lingkungan. |
| A10 | Dokumentasi hanya ditulis di folder `agent/` (kecuali user meminta lokasi lain). | Satu tempat sumber dokumentasi. |

### 0.2 Alur kerja agen ringkas

```mermaid
flowchart TD
    A["Terima tugas"] --> B["Baca agent/blueprint.md"]
    B --> C{"Modul terdampak?"}
    C -->|"Ya"| D["Baca / buat agent/{nama_modul}.md"]
    C -->|"Tidak"| D2["Baca dokumen terkait"]
    D --> E["Analisis kode & data aktual"]
    D2 --> E
    E --> F["Implementasi sesuai konvensi"]
    F --> G["Tambah / perbarui test"]
    G --> H["Jalankan test"]
    H --> I{"Lulus?"}
    I -->|"Tidak"| F
    I -->|"Ya"| J["Jalankan Pint: vendor/bin/pint --dirty --format agent"]
    J --> K["Update manual penggunaan + UML di agent/{nama_modul}.md"]
    K --> L{"Berubah proses/milestone?"}
    L -->|"Ya"| M["Update agent/blueprint.md"]
    L -->|"Tidak"| N["Selesai"]
    M --> N
```

### 0.3 Template dokumen modul

Setiap `agent/{nama_modul}.md` **wajib** memuat bagian ini (lihat §9 untuk template lengkap):

1. Identitas & status modul
2. Tujuan bisnis & aktor
3. Daftar file kode sumber
4. Route & kontrak endpoint
5. **Manual penggunaan** (langkah demi langkah untuk pengguna akhir)
6. Aturan bisnis & validasi
7. **UML** (Use Case, Activity/Sequence, State, Class/ER — sesuai kebutuhan modul)
8. Penanganan error & pesan
9. Pengujian (test yang ada dan yang perlu ditambah)
10. Utang teknis terkait
11. Checklist agen + riwayat perubahan

---

## 1. RINGKASAN EKSEKUTIF

Sistem **LUMINA** adalah aplikasi **Point of Sale (POS) + Manajemen Inventaris Lampu** berbasis
Laravel yang dipakai oleh **Admin** dan **Kasir** untuk:

- mengelola katalog lampu (SKU, spesifikasi teknis, harga, foto, kategori, supplier);
- mencatat mutasi stok (masuk, keluar, penyesuaian, reservasi penjualan);
- melakukan penjualan tunai dengan faktur dan kembalian;
- melakukan penjualan **kredit/online** melalui checkout dengan tiga gateway pembayaran
  (Manual, Midtrans, Xendit) dengan **reservasi stok** dan **pembatalan otomatis**;
- memverifikasi pembayaran secara manual maupun melalui webhook/scheduler;
- menghasilkan laporan penjualan, stok, dan pembayaran.

Nilai bisnis inti: **stok tidak boleh terjual dua kali** dan **status pembayaran tidak boleh
berubah dua kali**. Kedua prinsip ini diwujudkan dengan `lockForUpdate()`, transaksi database,
idempotensi status, dan penanda `stock_released_at`.

---

## 2. PEMETAAN SISTEM

### 2.1 Modul aktif

| Kode | Modul | Aktor | Dokumen | Status |
|---|---|---|---|---|
| M-AUTH | Autentikasi & Otorisasi | Admin, Kasir, Guest | [`autentikasi.md`](autentikasi.md) | Aktif |
| M-DASH | Dashboard & Notifikasi | Admin, Kasir | [`dashboard.md`](dashboard.md) | Aktif |
| M-MASTER | Master Data (Lampu, Kategori, Supplier) | Admin | [`master-data.md`](master-data.md) | Aktif |
| M-STOCK | Manajemen Stok Gudang | Admin, Kasir | [`stok.md`](stok.md) | Aktif |
| M-SALE | Penjualan Tunai (Kasir) | Admin, Kasir | [`penjualan.md`](penjualan.md) | Aktif |
| M-PAY | Checkout & Verifikasi Pembayaran | Admin, Kasir, Gateway | [`pembayaran.md`](pembayaran.md) | Aktif |
| M-GW | Gateway Pembayaran (Manual/Midtrans/Xendit) | Sistem, Gateway | [`gateway-pembayaran.md`](gateway-pembayaran.md) | Aktif |
| M-REPORT | Laporan Penjualan, Stok & Pembayaran | Admin, Kasir | [`laporan.md`](laporan.md) | Aktif |
| M-USER | Pengguna & Pengaturan Profil | Admin, Kasir | [`pengguna-dan-pengaturan.md`](pengguna-dan-pengaturan.md) | Aktif |
| M-CMP | Perbandingan Produk | Admin, Kasir | [`perbandingan-produk.md`](perbandingan-produk.md) | **Rusak / backlog** |

> **Audit dokumentasi 2026-12-04:** seluruh controller/model yang ada di `app/` sudah
> memiliki dokumen modul (manual penggunaan + UML). Tidak ada modul kode yang belum
> terdokumentasi; yang tersisa hanyalah **utang teknis kode** (lihat §7). Indeks navigasi
> dokumen ada di [`README.md`](README.md).

### 2.2 Komponen lintas modul (dokumentasi di blueprint ini)

| Komponen | Peran | Lokasi |
|---|---|---|
| `PaymentGateway` | Kontrak strategi pembayaran | `app/PaymentGateway.php` |
| `PaymentGatewayResolver` | Memilih gateway dari `config('payments.driver')` | `app/PaymentGatewayResolver.php` |
| `PaymentProcessor` | Transisi status + pelepasan stok (idempoten) | `app/PaymentProcessor.php` |
| `AppServiceProvider` | Bootstrap Five + view composer notifikasi stok menipis | `app/Providers/AppServiceProvider.php` |
| Scheduler `payments:expire` | Kedaluwarsa otomatis tiap jam | `routes/console.php` |
| Backup database | Prosedur dump/restore MySQL ke `storage/backups/` | [`backup-database.md`](backup-database.md) |
| Layout `layouts.admin` | Shell UI (sidebar, topbar, alert global) | `resources/views/layouts/admin.blade.php` |
| Tema `lumina.css` | Sistem warna gading/emas/arang untuk login & seluruh halaman admin | `public/css/lumina.css` |
| Aset latar login | Interior buram (lampu gantung + meja kayu) — SVG mandiri, menggantikan foto yang gagal digenerate | `public/images/lumina-interior-bg.svg` |
| Logo filamen | Ikon bohlam berfilamen `#D97706` + wordmark serif tipis | `public/images/lumina-mark.svg`, `resources/views/components/lumina-logo.blade.php` |

### 2.3 Konvensi penamaan dokumen

`agent/{nama_modul}.md` — huruf kecil, kebab-case, tanpa spasi. Gunakan tautan relatif
sesama dokumen, mis. `[pembayaran.md](pembayaran.md)`.

---

## 3. KONTEKS BISNIS & PERAN

### 3.1 Aktor

| Aktor | Hak akses | Catatan |
|---|---|---|
| **Guest** | Halaman login, endpoint webhook | Webhook dipanggil server gateway, bukan browser; CSRF dikecualikan. |
| **Kasir** | Semua modul operasional kecuali verifikasi manual pembayaran (`confirm`/`fail`). Menu/CRUD `users.*` **belum dibatasi** di kode (DEBT-20), jadi secara teknis kasir masih dapat membukanya. | Otorisasi inline: hanya `PaymentController::confirm()`/`fail()` yang memeriksa `auth()->user()?->role === 'admin'`. |
| **Admin** | Semua modul termasuk verifikasi pembayaran, user, pengaturan | Role disimpan di `users.role` (`admin`/`cashier`). |

### 3.2 Kamus bisnis

| Istilah | Arti |
|---|---|
| **Reservasi stok** | Stok dikurangi saat checkout (sebelum bayar), bukan saat pembayaran sukses. |
| **Pelepasan stok** | Stok dikembalikan saat pembayaran `failed`/`expired`, hanya sekali. |
| **Pembayaran terminal** | `success`, `failed`, `expired` — final, tidak bisa diubah lagi. |
| **Invoice** | Dokumen penjualan (`sales.invoice_number`, `INV-...`). |
| **Payment number** | Nomor transaksi internal `PAY-Ymd-His-XXXXXX` (`payment_number`). |
| **Reference** | ID unik yang dikirim ke gateway (`order_id` Midtrans / `external_id` Xendit). |
| **Stok menipis** | `lamps.stock <= lamps.minimum_stock`. |

---

## 4. ARSITEKTUR & TEKNOLOGI

### 4.1 Stack terpasang (terverifikasi)

| Lapisan | Teknologi / Versi | Catatan |
|---|---|---|
| Runtime | PHP 8.5.12 | Sesuai `AGENTS.md` (PHP 8.5) |
| Framework | Laravel 13.43.0 | `composer.json ^13.17` |
| Database | MySQL (`lampu_database`) aktif; SQLite in-memory untuk test | Default config `sqlite`, environment lokal memakai MySQL |
| UI | Blade + Bootstrap 5.3.3 CDN + tema `lumina.css` + Chart.js 4.4.7 CDN | **Aktif** (tema hangat sejak 2026-11-26) |
| Build | Vite 8 + Tailwind v4 + laravel-vite-plugin | Terpasang, **belum dipakai** halaman admin |
| Test | PHPUnit 12.5.44 + RefreshDatabase | Bukan Pest |
| Tooling | Pint 1.32.3, Boost 2.10.4, Pail, Pao, Tinker | Sesuai `composer show --direct` |

### 4.2 Pola arsitektur yang dipakai

| Pola | Implementasi | Lokasi |
|---|---|---|
| Strategy + Adapter | `PaymentGateway` + 3 implementasi | `app/*Gateway.php` |
| Resolver / Simple Factory | `PaymentGatewayResolver::for()`, `default()`, `isConfigured()` | `app/PaymentGatewayResolver.php` |
| Service layer (tipis) | `PaymentProcessor::applyStatus()`, `expireOverdue()`, `releaseStock()` | `app/PaymentProcessor.php` |
| Thin controller + Form Request | Validasi di `app/Http/Requests/*`, logika bisnis di service | `app/Http/Controllers/*` |
| Active Record Eloquent | Model dengan scope (`status`, `lowStock`, `search`) | `app/Models/*` |
| Pessimistic locking | `lockForUpdate()` di checkout, stok, dan `applyStatus()` | `PaymentController`, `StockController`, `PaymentProcessor` |
| View Composer | Notifikasi stok menipis global | `AppServiceProvider::boot()` |
| Scheduler + Artisan Command | `payments:expire` tiap jam | `routes/console.php` |
| Idempotent webhook | Guard `! isPending()` / status sama → return | `PaymentProcessor` |
| Fail-closed verifikasi | Signature/token salah → 401 | `PaymentWebhookController` |

> **Catatan arsitektur:** Service ditempatkan di root namespace `App\` (bukan `App\Services\`).
> Ikuti pola ini agar konsisten. Tidak ada middleware kustom, Policy, Gate, atau API Resources.

### 4.3 Alur request umum

```mermaid
flowchart LR
    U["Browser / Gateway"] --> R["routes/web.php"]
    R --> MW{"Guest?"}
    MW -->|"Ya, non-webhook"| L["Redirect /admin/login"]
    MW -->|"Tidak"| C["Controller"]
    C --> V["FormRequest / validasi inline"]
    V --> S["Service / Eloquent + DB::transaction"]
    S --> D[("MySQL")]
    S --> VW["Blade view / JSON"]
    VW --> U
```

**Khusus webhook:** `POST /payments/webhook` berada di luar grup `auth` dan dikecualikan dari
CSRF di `bootstrap/app.php`: `validateCsrfTokens(except: ['payments/webhook'])`.

---

## 5. MODEL DATA & RELASI

### 5.1 Diagram ER

```mermaid
erDiagram
    USERS ||--o{ SALES : "membuat"
    USERS ||--o{ STOCK_TRANSACTIONS : "mencatat"
    USERS ||--o{ PAYMENT_TRANSACTIONS : "memverifikasi"
    CATEGORIES ||--o{ LAMPS : "mengelompokkan"
    SUPPLIERS ||--o{ LAMPS : "memasok"
    LAMPS ||--o{ SALE_DETAILS : "dijual"
    LAMPS ||--o{ STOCK_TRANSACTIONS : "mutasi"
    SALES ||--o{ SALE_DETAILS : "berisi"
    SALES ||--o| PAYMENT_TRANSACTIONS : "dibayar oleh"

    USERS {
        bigint id PK
        string name
        string username
        string email
        enum role "admin|cashier"
    }
    CATEGORIES {
        bigint id PK
        string name UK
    }
    SUPPLIERS {
        bigint id PK
        string name
        string company_name
    }
    LAMPS {
        bigint id PK
        string sku UK
        string name
        decimal purchase_price
        decimal selling_price
        int stock
        int minimum_stock
    }
    SALES {
        bigint id PK
        string invoice_number UK
        enum status "pending|completed|cancelled"
        decimal total
    }
    SALE_DETAILS {
        bigint id PK
        bigint sale_id FK
        bigint lamp_id FK
        int quantity
        decimal subtotal
    }
    PAYMENT_TRANSACTIONS {
        bigint id PK
        string payment_number UK
        bigint sale_id FK UK
        string reference UK
        enum method "transfer|ewallet|qris|va|other"
        enum gateway "manual|midtrans|xendit"
        enum status "pending|success|failed|expired"
        timestamp expires_at
        timestamp stock_released_at
    }
    STOCK_TRANSACTIONS {
        bigint id PK
        bigint lamp_id FK
        enum type "in|out|adjustment|sale"
        int stock_before
        int stock_after
    }
```

### 5.2 Status & transisi

**Pembayaran (`payment_transactions.status`)**

```mermaid
stateDiagram-v2
    [*] --> Pending: checkout dibuat
    Pending --> Success: webhook / confirm / sync (paid)
    Pending --> Failed: webhook / fail / sync (failed)
    Pending --> Expired: scheduler payments:expire
    Pending --> Pending: sync masih pending (idempoten)
    Success --> Success: event ulang diabaikan
    Failed --> Failed: event ulang diabaikan
    Expired --> Expired: event ulang diabaikan
```

**Penjualan (`sales.status`)**

```mermaid
stateDiagram-v2
    [*] --> Completed: penjualan tunai
    [*] --> Pending: checkout pembayaran
    Pending --> Completed: pembayaran success
    Pending --> Cancelled: pembayaran failed/expired
    Completed --> Cancelled: pembatalan kasir (DEBT-06)
```

**Aturan status penting**
- `applyStatus()` hanya memproses status `success`/`failed`/`expired`; `pending` diabaikan.
- Guard idempoten: `if (! $payment->isPending() || $payment->status === $status) return`.
- `Success` → `Sale = completed`, `payment = amount`, `change = 0`, `paid_at = now()`.
- `Failed`/`Expired` → `Sale = cancelled` + `releaseStock()` sekali (`stock_released_at`).

### 5.3 Konfigurasi pembayaran

| Key | Default | Sumber |
|---|---|---|
| `payments.driver` | `manual` | `PAYMENT_GATEWAY` |
| `payments.expiry_minutes` | `1440` (24 jam) | `PAYMENT_EXPIRY_MINUTES` |
| `payments.methods` | transfer, ewallet, qris, va, other | `config/payments.php` |
| `payments.ewallets` | dana, ovo, gopay, shopeepay | `config/payments.php` |
| `payments.banks` | BCA, Mandiri, BNI, BRI + nomor rekening env | `config/payments.php` |
| Midtrans | `server_key`, `is_production=false`, URL Snap/API | `.env` |
| Xendit | `secret_key`, `callback_token`, `api_url` | `.env` |

`PaymentGatewayResolver::isConfigured()`: manual selalu `true`; Midtrans butuh `server_key`;
Xendit butuh `secret_key` + `callback_token`.

---

## 6. PROSES BISNIS DETAIL (BP)

### BP-01 · Autentikasi & Otorisasi

```mermaid
flowchart TD
    A["Guest buka /"] --> B{"Sudah login?"}
    B -->|"Ya"| C["Dashboard admin"]
    B -->|"Tidak"| D["GET /admin/login"]
    D --> E["Input username/email + password"]
    E --> F["POST /admin/login (route admin.authenticate)"]
    F --> G{"Auth::attempt sukses?"}
    G -->|"Tidak"| H["Kembali ke login + error"]
    G -->|"Ya"| I["Regenerate session + intended URL"]
    I --> C
    C --> J{"Aksi verifikasi pembayaran?"}
    J -->|"role = admin"| K["Izinkan confirm/fail"]
    J -->|"role = cashier"| L["HTTP 403"]
```

Aturan: redirect guest via `redirectGuestsTo('/admin/login')`; logout POST dengan CSRF;
`Admin` model adalah dead code (tabel `admins` tidak ada) — gunakan `App\Models\User`.

### BP-02 · Master Data (Lampu, Kategori, Supplier)

```mermaid
flowchart TD
    A["Buka Master Data"] --> B["Filter: search / kategori / supplier / stok menipis"]
    B --> C{"Aksi"}
    C -->|"Tambah/Edit"| D["FormRequest validasi"]
    D --> E{"Valid?"}
    E -->|"Tidak"| F["Tampilkan error, old()"]
    E -->|"Ya"| G["Simpan Eloquent"]
    C -->|"Hapus"| H{"Masih dipakai?"}
    H -->|"Ya"| I["Tolak hapus (foreign key / cek relasi)"]
    H -->|"Tidak"| J["Hapus + hapus foto lama (lampu)"]
    G --> K["Update daftar + alert sukses"]
```

Aturan penting: SKU uppercase & unik; `selling_price >= purchase_price`; kelvin 1000–12000;
foto jpeg/png/webp maks. 2MB; kategori/supplier/lampu yang masih dipakai tidak bisa dihapus.

### BP-03 · Mutasi Stok Gudang

```mermaid
flowchart TD
    A["Buka /stock"] --> B["Pilih lampu + jenis transaksi"]
    B --> C{"Jenis"}
    C -->|"in"| D["Tambah stok"]
    C -->|"out"| E{"Stok cukup?"}
    E -->|"Tidak"| F["Tolak"]
    E -->|"Ya"| G["Kurangi stok"]
    C -->|"adjustment"| H["Set ke new_stock"]
    D --> I["DB::transaction + lockForUpdate()"]
    G --> I
    H --> I
    I --> J["Catat StockTransaction (before → after)"]
    J --> K{"Stok menipis?"}
    K -->|"Ya"| L["Alert lowStockAlert"]
    K -->|"Tidak"| M["Selesai"]
```

### BP-04 · Penjualan Tunai (Kasir)

```mermaid
flowchart TD
    A["Sales create"] --> B["Tambah item: lampu + qty"]
    B --> C["Sistem hitung subtotal dari harga DB"]
    C --> D["Input diskon + uang bayar"]
    D --> E["POST /sales"]
    E --> F["Validasi: bayar >= total, stok cukup"]
    F --> G["DB::transaction + lockForUpdate()"]
    G --> H["Kurangi stok + StockTransaction type=sale"]
    H --> I["Sale status=completed, hitung kembalian"]
    I --> J["Faktur sales.show (cetak)"]
```

### BP-05 · Checkout & Reservasi Stok (Paling Kritis)

```mermaid
flowchart TD
    A["GET /payments/checkout"] --> B["Pilih metode + item + diskon"]
    B --> C["POST /payments/checkout"]
    C --> D["CheckoutRequest: normalisasi + hitung ulang subtotal"]
    D --> E{"Diskon <= subtotal & stok cukup?"}
    E -->|"Tidak"| F["Error validasi"]
    E -->|"Ya"| G["DB::transaction + lockForUpdate() tiap lampu"]
    G --> H["Buat Sale pending + SaleDetails"]
    H --> I["Kurangi stok + StockTransaction type=sale (reservasi)"]
    I --> J["Buat PaymentTransaction pending + reference + expires_at"]
    J --> K["DI LUAR transaksi: gateway.create(payment)"]
    K --> L{"Gateway berhasil?"}
    L -->|"Tidak"| M["applyStatus(FAILED) → stok dikembalikan"]
    L -->|"Ya"| N["Simpan reference/checkout_url/instructions/metadata"]
    N --> O["Redirect payments.show + polling status /15 detik"]
```

**Invariant bisnis:** harga selalu diambil dari database (tidak pernah dari request); `sale_id`,
`payment_number`, dan `reference` unik; reservation dicatat sebagai mutasi stok `sale`.

### BP-06 · Verifikasi / Pembatalan Pembayaran (3 jalur)

```mermaid
flowchart TD
    A1["Jalur 1: Webhook gateway"] --> P["PaymentWebhookController"]
    A2["Jalur 2: Admin manual"] --> Q["confirm() / fail()"]
    A3["Jalur 3: Tombol sync"] --> R["sync() → gateway.fetchStatus()"]
    P --> S["parseWebhook: verifikasi tanda tangan/token"]
    S --> T{"Valid?"}
    T -->|"Tidak"| U["HTTP 401"]
    T -->|"Ya"| V["Cari transaksi by reference"]
    Q --> V
    R --> V
    V --> W["PaymentProcessor::applyStatus"]
    W --> X{"Status terminal & transisi dari pending?"}
    X -->|"Tidak"| Y["Idempoten: return (tanpa efek)"]
    X -->|"Ya, success"| Z["Sale completed + paid_at"]
    X -->|"Ya, failed/expired"| AA["Sale cancelled + releaseStock()"]
    AA --> AB{"stock_released_at sudah ada?"}
    AB -->|"Ya"| AC["Lewati (idempoten)"]
    AB -->|"Tidak"| AD["Kembalikan stok + StockTransaction type=in"]
```

Verifikasi webhook: Midtrans `sha512(order_id+status_code+gross_amount+server_key)` dengan
`hash_equals` **lalu GET status ke API** (tidak percaya payload); Xendit header
`x-callback-token` dengan `hash_equals`; manual tidak punya webhook (`null`).

### BP-07 · Kedaluwarsa Otomatis

```mermaid
flowchart TD
    A["Scheduler hourly (cron Laravel)"] --> B["php artisan payments:expire"]
    B --> C["Query pending + expires_at <= now()"]
    C --> D["Untuk tiap: applyStatus(EXPIRED, payload reason)"]
    D --> E["Sale cancelled + stok dikembalikan sekali"]
    E --> F["Log jumlah transaksi"]
```

### BP-08 · Pelaporan

```mermaid
flowchart TD
    A["Pilih rentang tanggal"] --> B{"Jenis laporan"}
    B -->|"Penjualan"| C["Sales completed + detail + mutasi stok + terlaris"]
    B -->|"Penjualan"| C2["Sales pending + nominal (tidak masuk pendapatan final)"]
    B -->|"Pembayaran"| D["Agregat per status & metode + total diterima"]
    B -->|"Stok"| E["Stok per kategori + status menipis"]
    C --> F["Tampil 4 kartu + tabel / cetak"]
    C2 --> F
    D --> F
    E --> F
```

### BP-09 · Pengguna & Pengaturan Profil

```mermaid
flowchart TD
    A["Admin: /users"] --> B["Tambah/edit/hapus user"]
    B --> C["Validasi unik name/username/email + role"]
    C --> D{"Hapus akun sendiri?"}
    D -->|"Ya"| E["Tolak"]
    D -->|"Tidak"| F["Simpan + hash password"]
    G["Semua peran: /settings"] --> H["Ubah nama/username/email/password sendiri"]
    H --> I["PUT /settings"]
```

### BP-10 · Pembacaan Statistik Dashboard

```mermaid
flowchart TD
    A["GET /admin/dashboard"] --> B["Agregat bulanan completed + pending (Jan–Des)"]
    B --> C["Hitung metrik hari ini: completed & pending"]
    C --> D{"Ada completed tahun ini?"}
    D -->|"Tidak"| E["Tampilkan keterangan empty-state + garis pending"]
    D -->|"Ya"| F["Tampilkan dua garis: selesai & pending"]
    E --> G{"Chart.js termuat?"}
    F --> G
    G -->|"Ya"| H["Render Canvas Chart.js"]
    G -->|"Tidak"| I["Tampilkan salesChartFallback (tabel bulanan)"]
```

Aturan: `todaySales`/`todayRevenue` dan grafis garis padat **hanya** `sales.status = completed`;
invoice `pending` tidak menambah pendapatan final, tetapi ditampilkan sebagai catatan dan garis
putus-putus agar statistik tidak tampak kosong sebelum verifikasi pembayaran.

### BP-11 · Alur Kerja Harian End-to-End (Kasir & Admin)

```mermaid
flowchart TD
    A["Buka aplikasi /"] --> B{"Sudah login?"}
    B -->|"Tidak"| C["Login /admin/login"]
    B -->|"Ya"| D["Dashboard"]
    C --> D
    D --> E{"Cek kondisi"}
    E -->|"Stok menipis"| F["/stock → stok masuk / penyesuaian"]
    E -->|"Pembayaran pending"| G["/payments → detail transaksi"]
    E -->|"Siap jual"| H{"Jenis pembayaran"}
    H -->|"Tunai"| I["/sales/create → simpan → faktur completed"]
    H -->|"Non-tunai"| J["/payments/checkout → stok reservasi + invoice pending"]
    J --> K{"Gateway / verifikasi"}
    K -->|"Manual"| L["Admin buka /payments/{id} → Tandai Berhasil / Gagal"]
    K -->|"Midtrans / Xendit"| M["Webhook / sync / polling status"]
    K -->|"Lewat 24 jam"| N["Scheduler payments:expire → stok kembali"]
    I --> O["Stok berkurang + StockTransaction tercatat"]
    L --> P["success → sale completed / failed → sale cancelled + stok kembali"]
    M --> P
    N --> P
    O --> Q["/reports & /payments/report"]
    P --> Q
    Q --> R["Logout via menu profil"]
```

**Pembagian tugas harian**

| Waktu | Kasir | Admin |
|---|---|---|
| Pagi | Login, cek dashboard & stok menipis | Login, cek pembayaran pending dan stok |
| Operasional | Buat penjualan tunai / checkout non-tunai | Verifikasi `confirm`/`fail`, pantau webhook & sync |
| Jika stok rendah | Catat stok masuk lewat `/stock` | Setujui penyesuaian & audit mutasi |
| Akhir hari | Cetak faktur, cek riwayat penjualan | Tutup dengan laporan penjualan, pembayaran, stok |

**Aturan lintas proses:** setiap perubahan stok harus menghasilkan `StockTransaction`;
setiap pembayaran hanya boleh bertransisi sekali dari `pending` ke status terminal; laporan
harian membaca `completed` sebagai pendapatan final dan menampilkan `pending` sebagai catatan.

---

## 7. UTANG TEKNIS & RISIKO (Per 2026-12-04)

| ID | Masalah | Dampak | Milestone |
|---|---|---|---|
| DEBT-01 | Rute `lamp.compare` tidak terdaftar; `LampController::compare()` tidak bisa diakses; view lama menyebut rute ini | Fitur perbandingan mati | M1 |
| DEBT-02 | `resources/js/bootstrap.js` tidak ada, manifest Vite tidak ada; `npm run build` gagal | Build frontend gagal | M1 |
| DEBT-03 | `public/css/style.css` tidak ada, tapi dirujuk `lamp/app.blade.php` (2×) | Aset 404 | M1 |
| DEBT-04 | 5 view legacy `resources/views/lamp/*` memakai field model lama; `welcome.blade.php:270` menampilkan kode PHP mentah | UI usang/error | M1 |
| DEBT-05 | ~~`reports.stock` aktif tapi tidak ada tautan (orphan)~~ **Selesai 2026-11-27**: tautan di sidebar & halaman `/reports` | Fitur tersembunyi | ✅ Selesai |
| DEBT-06 | `sales.cancel` aktif tapi tidak ada tombol; pembatalan tidak mengembalikan stok | Inkonsistensi stok | M3 |
| DEBT-07 | `XenditGateway::fetchStatus()` memakai `reference` sebagai `invoice_id`; seharusnya `metadata['invoice_id']` | Sync Xendit 404 | M2 |
| DEBT-08 | Midtrans hanya mengirim `callbacks.finish`, belum Notification URL | Webhook tidak otomatis | M2 |
| DEBT-09 | Webhook tidak memfilter kolom `gateway` saat mencari transaksi | Risiko lintas gateway | M2 |
| DEBT-10 | `PaymentController::store()` memanggil gateway di luar DB transaction | State lokal bisa beda dengan gateway | M2 |
| DEBT-11 | `PaymentTransactionFactory` punya efek samping membuat User + Sale; `UserFactory` tidak isi `username`/`role` | Test data tidak bersih | M1 |
| DEBT-12 | ~~`users/index.blade.php` modal edit di dalam `<tbody>`, tidak memakai `old()`~~ **Selesai 2026-11-23**: modal dipindah keluar `<tbody>`, `old()` ditambahkan, regression test dibuat | HTML invalid, error hilang | ✅ Selesai |
| DEBT-13 | QRIS hanya teks payload, belum berupa gambar QR | UX pembayaran buruk | M4 |
| DEBT-14 | Otorisasi admin inline, bukan middleware/Policy; tidak ada rate limit webhook | Maintainability & keamanan | M6 |
| DEBT-15 | Tidak ada notifikasi email/queue; tabel `jobs` tidak dipakai | Tidak ada pemberitahuan transaksi | M5 |
| DEBT-16 | Cakupan test belum mencakup Midtrans, `sync()`, `status()`, manajemen user, settings, pembatalan sale | Regresi tidak terdeteksi | M1–M5 |
| DEBT-17 | `Admin` model dead code (tabel `admins` tidak ada) | Kebingungan pengembang | M1 |
| DEBT-18 | `expireOverdue()` menghitung `count()` sebelum loop; bisa tidak akurat saat race | Log jumlah menyesatkan | M3 |
| DEBT-19 | Grafik dashboard bergantung CDN Chart.js; sudah dimitigasi tabel `salesChartFallback` saat pustaka gagal dimuat | Risiko UX saat offline | ✅ Dimitigasi |
| DEBT-20 | Route & CRUD `users.*` hanya memakai middleware `auth`; **tidak ada** pemeriksaan `role === 'admin'`, sehingga kasir dapat menambah/mengubah/menghapus pengguna | Risiko eskalasi hak akses | M6 |

---

## 8. WORKFLOW & DEFINITION OF DONE

```mermaid
flowchart LR
    A["Issue / permintaan"] --> B["Baca blueprint + doc modul"]
    B --> C["Analisis & rencana (update doc bila perlu)"]
    C --> D["Implementasi"]
    D --> E["Test: php artisan test --compact"]
    E --> F["Pint: vendor/bin/pint --dirty --format agent"]
    F --> G["Update manual + UML di doc modul"]
    G --> H{"Proses berubah?"}
    H -->|"Ya"| I["Update blueprint"]
    H -->|"Tidak"| J["Review & selesai"]
    I --> J
```

**Definition of Done (semua harus terpenuhi):**
1. Perilaku sesuai BP dan aturan bisnis di blueprint + doc modul.
2. Test relevan lulus (`php artisan test --compact path/to/Test.php`).
3. `vendor/bin/pint --dirty --format agent` dijalankan jika ada file PHP berubah.
4. `agent/{nama_modul}.md` berisi **manual penggunaan** dan **UML** yang diperbarui.
5. Blueprint diperbarui bila proses/status/milestone berubah.
6. Utang teknis baru dicatat di §7 dengan ID `DEBT-xx`.
7. Modul baru ditambahkan ke indeks [`agent/README.md`](README.md).

---

## 9. TEMPLATE DOKUMEN MODUL

Salin template ini ke `agent/{nama_modul}.md` saat modul belum punya dokumentasi:

````markdown
# Modul: {Nama Modul}

> Status: Aktif / Backlog · Kode: M-XXX · Terakhir diperbarui: YYYY-MM-DD
> Dokumen terkait: [blueprint](blueprint.md), [modul lain](nama_lain.md)

## 1. Tujuan Bisnis & Aktor
...
## 2. File Kode Sumber
| Path | Peran |
...
## 3. Route & Kontrak Endpoint
| Method | URI | Nama | Akses | Keterangan |
...
## 4. Manual Penggunaan
### 4.1 Prasyarat
### 4.2 Langkah-langkah (_use case_)
1. ...
## 5. Aturan Bisnis & Validasi
...
## 6. UML
### 6.1 Use Case
```mermaid
flowchart LR ...
```
### 6.2 Sequence / Activity
```mermaid
sequenceDiagram ...
```
### 6.3 State
```mermaid
stateDiagram-v2 ...
```
### 6.4 Class / ER (bila relevan)
```mermaid
classDiagram ...
```
## 7. Penanganan Error
...
## 8. Pengujian
...
## 9. Utang Teknis Terkait
...
## 10. Checklist Agen & Riwayat Perubahan
- [ ] Membaca blueprint
- [ ] Memperbarui manual penggunaan
- [ ] Memperbarui UML
- [ ] Test lulus & Pint dijalankan
| Tanggal | Agen | Perubahan |
````

---

## 10. MILESTONE ROADMAP

> Target waktu relatif terhadap tanggal blueprint (Nov 2026). Sesuaikan saat sprint dimulai.

| ID | Milestone | Periode | Deliverable Utama | Acceptance Criteria | Status |
|---|---|---|---|---|---|
| **M0** | Fondasi & Pembayaran Manual | Nov 2026 (selesai) | CRUD master data, stok, kasir, checkout manual, webhook, scheduler, 15 test | Alur checkout → verifikasi → stok kembali berjalan; test `PaymentFlowTest` & `LuminaManagementTest` lulus | ✅ Selesai |
| **M1** | Stabilitas & Kebersihan Teknis | Des 2026 | Perbaiki DEBT-01, 02, 03, 04, 05, 11, 12, 17; test dasar lengkap | `lamp.compare` accessible, `npm run build` sukses, tidak ada view legacy aktif, tidak ada error render (**DEBT-05 selesai 2026-11-27**) | ⬜ Rencana |
| **M2** | Integrasi Gateway Produksi | Jan 2027 | Notification URL Midtrans, fix Xendit `fetchStatus`, filter gateway webhook, transactional outbox, test gateway | Webhook Midtrans & Xendit terverifikasi otomatis; sync Xendit sukses; duplicate event tidak mengubah status | ⬜ Rencana |
| **M3** | Konsistensi Stok & Audit | Feb 2027 | Pembatalan sale mengembalikan stok, lock audit, koreksi `expireOverdue`, stok menipis notifikasi | Batal invoice → stok & `StockTransaction` konsisten; log expiry akurat | ⬜ Rencana |
| **M4** | Pengalaman Checkout & Kasir | Mar 2027 | QRIS image, ringkasan keranjang, konfirmasi pembayaran, UX error | QRIS dapat dipindai sebagai gambar; kasir bisa transaksi tanpa reload berlebihan | ⬜ Rencana |
| **M5** | Pelaporan & Notifikasi | Apr 2027 | Export laporan, filter dashboard, notifikasi email/queue via jobs | Laporan bisa diekspor; notifikasi sukses/gagal terkirim; dashboard filter periode dengan statistik `completed` + `pending` tetap terbaca | ⬜ Rencana |
| **M6** | Arsitektur Lanjutan | Mei 2027+ | Middleware/Policy, rate limit webhook, API versioning, multi-outlet, coverage >80% | Otorisasi terpusat; webhook tahan brute force; API terdokumentasi | ⬜ Rencana |

### 10.1 Rincian milestone terdekat (M1)

1. Tambah `GET /lamps/compare` → `LampController@compare`; samakan guard 2–3 produk dengan validasi 1–4 di controller.
2. Buat `resources/js/bootstrap.js` atau hapus import; jalankan `npm install && npm run build`; pastikan `public/build/manifest.json` ada.
3. Salin `resources/css/style.css` ke `public/css/style.css` atau hapus view legacy.
4. Hapus/mark `resources/views/lamp/{app,welcome,index,detail,login}.blade.php` dari alur aktif.
5. ~~Tambah tautan `reports.stock` di sidebar~~ **Selesai 2026-11-27**; tersisa tombol batal sale (dengan pengembalian stok di M3).
6. Perbaiki factory user & hapus `App\Models\Admin`. (**Catatan:** HTML modal user sudah diperbaiki — DEBT-12 selesai.)
7. Tambah test: Midtrans signature/mapStatus, `payments.sync`, `payments.status`, user/settings.

---

## 11. GLOSSARI

| Istilah | Definisi |
|---|---|
| **Gateway** | Penyedia layanan pembayaran: manual, Midtrans, Xendit. |
| **Snap** | Endpoint Midtrans untuk membuat token pembayaran. |
| **Invoice** | `Xendit` memakai istilah invoice untuk tagihan (`external_id` = reference). |
| **View Composer** | Mekanisme Laravel menyuntik data ke semua view yang cocok (`layouts.admin`). |
| **Idempoten** | Operasi yang aman diulang; tidak menimbulkan efek ganda. |
| **Reservasi** | Pengurangan stok sementara saat checkout. |
| **Terminal** | Status akhir yang tidak bisa berubah lagi. |

---

## 12. RIWAYAT PERUBAHAN

| Tanggal | Versi | Perubahan | Oleh |
|---|---|---|---|
| 2026-11-23 | 1.0 | Blueprint awal: kontrak agen, 9 proses bisnis, model data, 18 utang teknis, roadmap M0–M6, template doc modul | Agen dokumentasi |
| 2026-11-23 | 1.1 | Konfirmasi akun admin boleh diedit; DEBT-12 selesai (modal user valid + `old()`); tambah `UserManagementTest` (5 test) | Agen dokumentasi |
| 2026-11-23 | 1.2 | Backup database `lampu_database` tersimpan di `storage/backups/`; tambah prosedur `backup-database.md` | Agen dokumentasi |
| 2026-11-26 | 1.3 | Desain ulang UI: logo bohlam minimalis, kartu login terpusat, sidebar terang, kartu metrik, tabel watt/kelvin & badge stok via `public/css/lumina.css`; proses/status/milestone tidak berubah | Agen |
| 2026-11-26 | 1.4 | Penyesuaian keterangan: kanvas `#F5F1EA`, sidebar `#F4F1EB`, kartu tetap `#FFFFFF`, bayangan kartu diperkuat — kontras naik tanpa keluar palet | Agen |
| 2026-11-26 | 1.5 | Sidebar: hapus label grup, grup dipisah jarak. Topbar: lonceng notifikasi stok menipis + menu profil (Profil Saya, Pengaturan, Logout). Rute & alur tidak berubah | Agen |
| 2026-11-26 | 1.6 | Sidebar: jarak antargrup dan antaritem dihilangkan (Dashboard–Pengaturan rapat). Hanya CSS, tanpa perubahan rute | Agen |
| 2026-11-26 | 1.7 | Hapus tombol Logout bawah sidebar; Logout tetap tersedia di dropdown profil topbar | Agen |
| 2026-11-26 | 1.8 | Dropdown profil hanya memuat Profil Saya dan Logout (Pengaturan tetap di sidebar, tanpa duplikat) | Agen |
| 2026-11-26 | 1.9 | Revisi tampilan: latar interior buram (SVG mandiri), bohlam filamen `#D97706`, wordmark serif tipis Cormorant Garamond 300, input amber + ikon mata, judul/metrik internal serif; rute, proses, dan status tidak berubah | Agen |
| 2026-11-27 | 2.0 | Perbaikan laporan "statistik tidak ada": tambah BP-10 pembacaan statistik dashboard; kartu & grafik menampilkan invoice/nominal `pending` di samping `completed`; fallback tabel saat Chart.js gagal; DEBT-19; `DashboardStatisticsTest` (2 test). Rute & status transaksi tidak berubah | Agen |
| 2026-11-27 | 2.1 | Perbaikan laporan "hilang semua": BP-08 diperbarui dengan agregat `pending`; halaman `/reports` memuat 4 kartu ringkasan, tabel invoice pending, dan banner empty-state; DEBT-05 selesai (tautan `reports.stock`); `ReportStatisticsTest` (2 test). Rute & status transaksi tidak berubah | Agen |
| 2026-12-04 | 2.2 | Audit dokumentasi menyeluruh: koreksi URI login (`POST /admin/login`), koreksi DEBT pembatalan sale (DEBT-06), koreksi hak akses kasir + DEBT-20 (CRUD user belum dibatasi role), tambah BP-11 alur kerja harian end-to-end, tambah indeks [`README.md`](README.md), sinkronkan status DEBT-05 dan respons webhook 404/422 di dokumen modul. Tidak ada perubahan kode/perilaku | Agen dokumentasi |
