# Modul: Checkout & Verifikasi Pembayaran

> Status: **Aktif** · Kode: **M-PAY** · Terakhir diperbarui: 2026-11-26
> Dokumen terkait: [blueprint](blueprint.md), [gateway pembayaran](gateway-pembayaran.md), [penjualan](penjualan.md), [stok](stok.md), [laporan](laporan.md)

## 1. Tujuan Bisnis & Aktor

Menangani penjualan yang pembayarannya tidak tunai: pelanggan/kasir membuat pesanan,
**stok langsung di-reservasi**, pembayaran dilakukan lewat gateway (atau transfer manual),
lalu status akhir diverifikasi. Sistem menjamin **tidak ada stok terjual dua kali** dan
**status pembayaran tidak berubah dua kali** (idempotensi).

| Aktor | Peran |
|---|---|
| Kasir | Membuat checkout, melihat status, mencoba sync |
| Admin | Semua di atas + `confirm()` / `fail()` manual |
| Gateway | Mengirim webhook ke `POST /payments/webhook` |
| Scheduler | Menjalankan `payments:expire` tiap jam |

## 2. File Kode Sumber

| Path | Peran |
|---|---|
| `app/Http/Controllers/PaymentController.php` | `checkout`, `store`, `index`, `show`, `status`, `sync`, `confirm`, `fail`, `report` |
| `app/Http/Controllers/PaymentWebhookController.php` | Single-action webhook (lihat [`gateway-pembayaran.md`](gateway-pembayaran.md)) |
| `app/Http/Requests/CheckoutRequest.php` | Validasi item, metode, provider, diskon |
| `app/PaymentProcessor.php` | `applyStatus`, `expireOverdue`, `releaseStock` |
| `app/Models/PaymentTransaction.php` | Konstanta status/metode, scope, helper, generator nomor |
| `database/migrations/2026_11_22_023747_create_payment_transactions_table.php` | Schema transaksi pembayaran |
| `database/migrations/2026_11_22_023800_add_pending_to_sales_status.php` | Menambah status `pending` di `sales` |
| `database/seeders/PaymentSeeder.php` | Data demo success/failed/expired/pending |
| `config/payments.php` | Driver, expiry, metode, rekening, e-wallet |
| `routes/console.php` | Command `payments:expire` + scheduler hourly |
| `resources/views/payments/{checkout,show,index,report}.blade.php` | UI checkout, detail, riwayat, laporan |

## 3. Route & Kontrak Endpoint

| Method | URI | Nama | Akses | Keterangan |
|---|---|---|---|---|
| GET | `/payments/checkout` | `payments.checkout` | Auth | Form checkout + info gateway |
| POST | `/payments/checkout` | `payments.store` | Auth | Buat pesanan + reservasi stok |
| GET | `/payments` | `payments.index` | Auth | Riwayat + filter + 6 statistik |
| GET | `/payments/{payment}` | `payments.show` | Auth | Detail + instruksi + polling |
| GET | `/payments/{payment}/status` | `payments.status` | Auth | JSON status untuk polling |
| POST | `/payments/{payment}/sync` | `payments.sync` | Auth | Tanya status ke gateway |
| POST | `/payments/{payment}/confirm` | `payments.confirm` | **Admin** | Tandai berhasil manual |
| POST | `/payments/{payment}/fail` | `payments.fail` | **Admin** | Tandai gagal + lepas stok |
| GET | `/payments/report` | `payments.report` | Auth | Laporan pembayaran |
| POST | `/payments/webhook` | `payments.webhook` | Publik, CSRF exempt | Webhook gateway |

> Urutan route `status`/`sync`/`confirm`/`fail` diletakkan **sebelum** `/{payment}` agar tidak tertelan route binding.

## 4. Manual Penggunaan

### 4.1 Membuat checkout
1. Buka menu **Operasional → Checkout Pembayaran** (`/payments/checkout`).
2. Jika gateway belum dikonfigurasi, muncul peringatan: mode manual, verifikasi oleh admin.
3. Isi **Nama Pelanggan**, tambahkan item (produk + jumlah), dan **Diskon** opsional.
4. Pilih **Metode Pembayaran**: `Transfer Bank`, `E-Wallet`, `QRIS`, `Virtual Account`, atau `Lainnya`.
   - Jika **E-Wallet**, kolom **Provider** wajib dipilih (DANA/OVO/GoPay/ShopeePay).
5. Panel instruksi menyesuaikan metode (rekening bank, nomor e-wallet, payload QRIS, nomor VA).
6. Klik **Buat Pesanan & Lanjut Bayar**.
7. Sistem membuat invoice `pending` dan **langsung mengurangi stok** (reservasi). Halaman detail pembayaran tampil.

### 4.2 Membayar
- **Manual (transfer/e-wallet/QRIS/VA):** ikuti instruksi di halaman detail, lalu minta admin verifikasi.
- **Midtrans / Xendit:** klik **Bayar Sekarang** → halaman checkout gateway (tab baru).

### 4.3 Memantau status
- Halaman detail melakukan **polling otomatis tiap 15 detik** ke `/payments/{id}/status`; halaman memuat ulang saat status berubah.
- Tombol **Cek Status ke Gateway** tersedia hanya untuk gateway non-manual dan status masih `pending`.

### 4.4 Verifikasi manual (khusus Admin)
1. Buka detail pembayaran yang masih **Menunggu**.
2. Isi **Catatan Verifikasi** (opsional).
3. Klik **Tandai Berhasil (Verifikasi Manual)** → status `success`, invoice `completed`, `paid_at` tercatat. **Stok tidak berubah lagi** (sudah dikurangi saat checkout).
   Atau klik **Tandai Gagal** → konfirmasi dialog → status `failed`, invoice `cancelled`, **stok dikembalikan otomatis sekali**.
4. Kartu **Diverifikasi Oleh** menampilkan nama admin, waktu, dan catatan.

### 4.5 Kedaluwarsa otomatis
- Pembayaran `pending` yang melewati `expires_at` (default 24 jam) ditandai `expired` oleh scheduler `payments:expire` (tiap jam).
- Invoice menjadi `cancelled` dan stok dikembalikan sekali oleh `releaseStock()`.

### 4.6 Mencari transaksi
1. Di `/payments`, gunakan filter **Pencarian**, **Status**, **Metode**, dan **Tanggal Dari**.
2. Enam kartu statistik menampilkan: Semua, Menunggu, Berhasil, Gagal, Kedaluwarsa, Total Diterima.
3. Klik **Detail** pada baris untuk membuka halaman pembayaran.

> **Catatan UI (2026-11-26):** halaman checkout/riwayat/laporan mengikuti tema global
> `css/lumina.css` — metrik ringkas, badge status lembut, dan tombol checkout berwarna emas.
> Logika reservasi, webhook, dan verifikasi tidak berubah.

## 5. Aturan Bisnis & Validasi

| Aturan | Detail |
|---|---|
| Item | 1–20 item; harga dihitung ulang dari `Lamp::selling_price` di database |
| Diskon | Tidak boleh melebihi subtotal |
| Provider | Wajib jika metode `ewallet` |
| Stok | Dicek & dikurangi dalam `DB::transaction` dengan `lockForUpdate()` |
| Nomor | `payment_number` = `PAY-Ymd-His-XXXXXX`; `reference` unik global (= payment_number saat dibuat), dipakai sebagai `order_id`/`external_id` |
| Kedaluwarsa | `expires_at = now() + config('payments.expiry_minutes')` |
| Status awal | `pending`; `sale.status = pending`, `payment = 0`, `change = 0` |
| Transisi | Hanya `pending → success/failed/expired`; status terminal final (idempoten) |
| Success | `paid_at = now()`, `Sale = completed`, `payment = amount`, `change = 0` |
| Failed/Expired | `Sale = cancelled`, `releaseStock()` dengan guard `stock_released_at` |
| Verified by | Diisi hanya jika ada `User` (webhook biasanya tanpa user) |
| Admin only | `confirm()` / `fail()` menolak kasir dengan 403 |
| Sync | Ditolak untuk status final dan gateway `manual` (`fetchStatus()` mengembalikan `null`) |

## 6. UML

### 6.1 Use Case

```mermaid
flowchart LR
    K["Kasir"] --> UC1["Buat checkout"]
    K --> UC2["Lihat status & instruksi"]
    K --> UC3["Sync ke gateway"]
    A["Admin"] --> UC4["Tandai berhasil"]
    A --> UC5["Tandai gagal"]
    A --> UC6["Lihat riwayat & laporan"]
    G["Gateway"] --> UC7["Kirim webhook"]
    S["Scheduler"] --> UC8["Expire otomatis"]
    UC1 --> C["PaymentController"]
    UC4 --> P["PaymentProcessor::applyStatus"]
    UC5 --> P
    UC7 --> P
    UC8 --> P
    P --> DB[("payments, sales, lamps, stock_transactions")]
```

### 6.2 Sequence — Checkout & reservasi stok

```mermaid
sequenceDiagram
    participant K as Kasir
    participant F as Form checkout
    participant R as CheckoutRequest
    participant C as PaymentController
    participant GW as Gateway
    participant P as PaymentProcessor
    participant D as Database

    K->>F: Isi item, metode, diskon
    F->>R: POST /payments/checkout
    R->>R: Hitung ulang subtotal, cek diskon & stok
    R->>C: store(data)
    C->>D: BEGIN + lockForUpdate tiap lampu
    C->>D: Sale pending + SaleDetails
    C->>D: Kurangi stok + StockTransaction type=sale
    C->>D: Payment pending + reference + expires_at
    C->>D: COMMIT
    C->>GW: gateway.create(payment) (di luar transaksi)
    GW-->>C: reference, checkout_url, instructions, metadata
    C->>D: Update reference/url/instruksi
    C-->>K: Redirect payments.show
    loop Tiap 15 detik
        K->>C: GET payments.status
        C-->>K: JSON status
    end
```

### 6.3 Sequence — Tiga jalur verifikasi

```mermaid
sequenceDiagram
    participant G as Gateway / Admin / Scheduler
    participant C as Controller/Webhook
    participant P as PaymentProcessor
    participant D as Database

    alt Webhook
        G->>C: POST /payments/webhook
        C->>C: parseWebhook + verifikasi tanda tangan
        C->>P: applyStatus(status, payload)
    else Manual admin
        G->>C: POST confirm / fail
        C->>C: Cek role = admin
        C->>P: applyStatus(status, payload, user, note)
    else Scheduler
        G->>C: payments:expire
        C->>P: applyStatus(EXPIRED, reason)
    end
    P->>D: lockForUpdate payment
    P->>P: Guard idempoten + whitelist status
    alt Success
        P->>D: Sale completed, paid_at
    else Failed / Expired
        P->>D: Sale cancelled
        P->>P: releaseStock jika stock_released_at null
        P->>D: Stok kembali + StockTransaction type=in
    end
    P-->>C: Payment terbaru
```

### 6.4 State machine

```mermaid
stateDiagram-v2
    [*] --> Pending: checkout
    Pending --> Success: webhook paid / admin confirm / sync paid
    Pending --> Failed: webhook failed / admin fail / sync failed
    Pending --> Expired: payments:expire
    Pending --> Pending: sync masih pending (diabaikan)
    Success --> Success: event duplikat diabaikan
    Failed --> Failed: event duplikat diabaikan
    Expired --> Expired: event duplikat diabaikan
    note right of Success
        Sale = completed
        stok tidak diubah
    end note
    note right of Failed
        Sale = cancelled
        stok dilepas sekali
    end note
```

### 6.5 Class diagram

```mermaid
classDiagram
    class PaymentController {
        +checkout()
        +store()
        +show()
        +status()
        +sync()
        +confirm()
        +fail()
        +index()
        +report()
    }
    class PaymentProcessor {
        +applyStatus(payment, status, payload, user, note)
        +expireOverdue()
        -releaseStock(payment)
    }
    class PaymentTransaction {
        +string payment_number
        +string reference
        +enum method
        +enum gateway
        +enum status
        +timestamp expires_at
        +timestamp paid_at
        +timestamp stock_released_at
        +isPending()
        +isSuccessful()
        +generateNumber()
        +sale()
        +verifiedBy()
    }
    class Sale {
        +enum status
        +decimal total
        +details()
        +payment()
    }
    PaymentController --> PaymentProcessor
    PaymentProcessor --> PaymentTransaction
    PaymentTransaction "1" --> "1" Sale
```

## 7. Penanganan Error

| Kondisi | Respons |
|---|---|
| Diskon > subtotal / stok kurang | Error validasi, checkout batal |
| Gateway gagal dibuat | `applyStatus(FAILED)` → stok kembali |
| Webhook token/signature salah | HTTP 401 (fail-closed) |
| Webhook event null / format tidak dikenal | HTTP 422 |
| Webhook valid tetapi `reference` tidak ditemukan | HTTP 404 |
| Kasir `confirm`/`fail` | HTTP 403 |
| Status sudah final | Idempoten, tidak ada perubahan; respons 200 |
| Gateway belum dikonfigurasi | Alert di halaman checkout, mode manual |

## 8. Pengujian

`tests/Feature/PaymentFlowTest.php` (8 test):
1. render halaman checkout & login branded;
2. checkout membuat `pending` + reservasi stok (85.000 × 2 = 170.000, stok 10→8);
3. validasi metode & provider;
4. admin `confirm` tanpa mengubah stok;
5. kasir `confirm` → 403;
6. `failed` melepas stok **tepat sekali** (idempoten);
7. webhook Xendit token salah → 401, token benar → `success`;
8. webhook `EXPIRED` dua kali → stok kembali sekali; scheduler `payments:expire`.

**Perlu ditambah (M1/M2):** test `payments.sync`, test `payments.status` JSON, test Midtrans create/signature/mapStatus, test filter laporan.

## 9. Utang Teknis Terkait

| ID | Masalah | Milestone |
|---|---|---|
| DEBT-07 | `XenditGateway::fetchStatus()` salah pakai `reference` sebagai invoice id | M2 |
| DEBT-08 | Midtrans belum ada Notification URL | M2 |
| DEBT-09 | Webhook tidak filter `gateway` saat cari transaksi | M2 |
| DEBT-10 | `gateway.create()` dipanggil di luar DB transaction | M2 |
| DEBT-13 | QRIS baru teks payload, belum gambar QR | M4 |
| DEBT-16 | Test `sync`/`status`/Midtrans belum ada | M1–M2 |
| DEBT-18 | `expireOverdue()` menghitung count sebelum loop | M3 |

## 10. Checklist Agen & Riwayat Perubahan

- [x] Membaca `agent/blueprint.md`
- [x] Manual penggunaan ditulis
- [x] UML (use case, sequence checkout, sequence verifikasi, state, class) ditulis
- [x] Invariant reservasi & idempotensi diverifikasi dari `PaymentProcessor`

| Tanggal | Agen | Perubahan |
|---|---|---|
| 2026-11-23 | Agen dokumentasi | Dokumen awal modul M-PAY |
| 2026-11-26 | Agen | Tema global `lumina.css` diterapkan (tanpa perubahan alur pembayaran) |
| 2026-12-04 | Agen dokumentasi | Audit: koreksi respons webhook — event null/format salah `422`, reference tidak ditemukan `404` (sesuai `PaymentWebhookController`) |
