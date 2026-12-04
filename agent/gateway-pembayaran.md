# Modul: Gateway Pembayaran (Manual / Midtrans / Xendit)

> Status: **Aktif** · Kode: **M-GW** · Terakhir diperbarui: 2026-11-23
> Dokumen terkait: [blueprint](blueprint.md), [pembayaran](pembayaran.md), [autentikasi](autentikasi.md)

## 1. Tujuan Bisnis & Aktor

Menyediakan satu kontrak pembayaran yang bisa ditukar-tukar (*strategy pattern*) agar
modul checkout tidak peduli apakah pembayaran diproses manual, Midtrans, atau Xendit.
Gateway bertugas membuat instruksi/checkout, mem-parsing webhook, dan mengambil status
terbaru dari server penyedia.

| Aktor | Peran |
|---|---|
| `PaymentController` | Memanggil `create()` saat checkout dan `fetchStatus()` saat sync |
| `PaymentWebhookController` | Menerima webhook, verifikasi, lalu memanggil `applyStatus()` |
| Gateway eksternal | Mengirim notifikasi & menyimpan status pembayaran |
| Administrator | Menentukan `PAYMENT_GATEWAY` dan kredensial via `.env` |

## 2. File Kode Sumber

| Path | Peran |
|---|---|
| `app/PaymentGateway.php` | Interface kontrak (`create`, `parseWebhook`, `fetchStatus`) |
| `app/ManualGateway.php` | Instruksi transfer/e-wallet/QRIS/VA tanpa HTTP |
| `app/MidtransGateway.php` | Snap API + verifikasi signature + status API |
| `app/XenditGateway.php` | Invoice API + callback token + status API |
| `app/PaymentGatewayResolver.php` | `default()`, `for()`, `drivers()`, `isConfigured()` |
| `app/PaymentVerificationException.php` | Exception marker → HTTP 401 |
| `app/Http/Controllers/PaymentWebhookController.php` | Endpoint webhook publik |
| `config/payments.php`, `.env.example` | Konfigurasi driver, kredensial, expiry, rekening |
| `bootstrap/app.php` | CSRF dikecualikan untuk `payments/webhook` |

## 3. Kontrak & Endpoint

### 3.1 Kontrak `PaymentGateway`

| Method | Input | Output | Keterangan |
|---|---|---|---|
| `create()` | `PaymentTransaction` | `array{reference, checkout_url, instructions, metadata, expires_at}` | Membuat sesi/instruksi pembayaran |
| `parseWebhook()` | `Request` | `?array{reference, status, payload}` atau `null` | Verifikasi + normalisasi event |
| `fetchStatus()` | `PaymentTransaction` | `?string` | Status terminal/pending dari server gateway |

### 3.2 Endpoint webhook

| Method | URI | Nama | Akses |
|---|---|---|---|
| POST | `/payments/webhook?gateway=midtrans\|xendit` | `payments.webhook` | Publik, **CSRF exempt** |

### 3.3 Pemetaan status

| Gateway | Status sumber | Status internal |
|---|---|---|
| Midtrans | `settlement`, `capture`, `success` | `success` |
| Midtrans | `pending`, `fraud_status = challenge` | `pending` |
| Midtrans | `expire` | `expired` |
| Midtrans | `cancel`, `deny`, `failure` | `failed` |
| Xendit | `PAID`, `COMPLETED`, `SETTLED` | `success` |
| Xendit | `EXPIRED` | `expired` |
| Xendit | `FAILED`, `CANCELED`, `CANCELLED` | `failed` |
| Xendit | lainnya | `pending` |
| Manual | tidak ada webhook | verifikasi admin |

## 4. Manual Penggunaan (Operator / Admin)

### 4.1 Memilih gateway
1. Buka `.env`, set `PAYMENT_GATEWAY=manual|midtrans|xendit`.
2. Untuk Midtrans: isi `MIDTRANS_SERVER_KEY`, opsional `MIDTRANS_IS_PRODUCTION=true`, `MIDTRANS_SNAP_URL`, `MIDTRANS_API_URL`.
3. Untuk Xendit: isi `XENDIT_SECRET_KEY`, `XENDIT_CALLBACK_TOKEN`, opsional `XENDIT_API_URL`.
4. Untuk manual: isi rekening `PAYMENT_BANK_BCA`, `PAYMENT_BANK_MANDIRI`, `PAYMENT_BANK_BNI`, `PAYMENT_BANK_BRI` dan `PAYMENT_EXPIRY_MINUTES`.
5. Jalankan `php artisan config:clear` setelah mengubah `.env`.

### 4.2 Mode manual
- **Transfer Bank:** tampilkan daftar rekening + kode pembayaran dari `reference`.
- **E-Wallet:** nomor tiruan dibentuk dari digit `payment_number` + `reference`; provider wajib dipilih.
- **QRIS:** payload berformat `LUMINA|<kode>|<amount>` (baru teks, belum gambar — DEBT-13).
- **VA:** nomor diawali `8808` + 9 digit acak.
- Pembayar melakukan transfer, lalu admin membuka detail pembayaran dan menekan **Tandai Berhasil**.

### 4.3 Mode Midtrans
1. Checkout membuat transaksi Snap dengan `order_id = reference`, `gross_amount = amount`, `callbacks.finish = route('payments.show')`.
2. Pelanggan diarahkan ke `checkout_url` / `snap_token`.
3. **Penting (DEBT-08):** atur *Payment Notification URL* di dashboard Midtrans ke `https://domain/payments/webhook?gateway=midtrans` agar status otomatis.
4. Webhook memverifikasi `sha512(order_id + status_code + gross_amount + server_key)` dengan `hash_equals`, lalu **GET status ke API Midtrans** sebelum memproses.

### 4.4 Mode Xendit
1. Checkout membuat invoice via `POST /v2/invoices` dengan `external_id = reference`, `invoice_duration = expiry_minutes * 60`, `callback_url = route('payments.webhook', ['gateway' => 'xendit'])`.
2. Metode yang dikirim: VA BCA/Mandiri/BNI/BRI, DANA/OVO/GoPay/ShopeePay, QRIS.
3. Simpan hasil `invoice_url` sebagai `checkout_url` dan `invoice_id` di `metadata`.
4. Webhook wajib mengirim header `x-callback-token` yang cocok dengan `XENDIT_CALLBACK_TOKEN`.
5. Tombol **Cek Status ke Gateway** saat ini berisiko 404 (DEBT-07) — perbaiki memakai `metadata['invoice_id']`.

### 4.5 Melihat gateway aktif
Halaman `/payments/checkout` menampilkan label gateway dari `PaymentGatewayResolver::drivers()` dan peringatan jika `isConfigured()` bernilai `false`.

## 5. Aturan Bisnis & Validasi

| Aturan | Detail |
|---|---|
| Driver default | `manual` jika `PAYMENT_GATEWAY` tidak diisi |
| Kesiapan gateway | Manual selalu siap; Midtrans butuh `server_key`; Xendit butuh `secret_key` + `callback_token` |
| Reference unik | Dipakai sebagai `order_id`/`external_id`; unik di tabel pembayaran |
| Timeout HTTP | 15 detik; `ConnectionException`/`RequestException` → `RuntimeException` |
| Verifikasi | Hash dibandingkan dengan `hash_equals`; token salah → `PaymentVerificationException` → 401 |
| Tidak percaya payload | Midtrans melakukan GET status ke API setelah verifikasi signature |
| Idempotensi | Event duplikat diabaikan oleh `PaymentProcessor::applyStatus()` |
| Filter gateway webhook | Parameter `?gateway=` dibatasi hanya driver yang dikenal (DEBT-09: belum dipakai saat lookup) |

## 6. UML

### 6.1 Use Case

```mermaid
flowchart LR
    C["PaymentController"] --> UC1["Pilih gateway"]
    C --> UC2["Buat checkout"]
    G["Gateway eksternal"] --> UC3["Kirim webhook"]
    A["Admin"] --> UC4["Lihat status gateway aktif"]
    UC1 --> R["PaymentGatewayResolver"]
    R --> M["ManualGateway"]
    R --> MG["MidtransGateway"]
    R --> XG["XenditGateway"]
    UC2 --> M
    UC2 --> MG
    UC2 --> XG
    UC3 --> W["PaymentWebhookController"]
    W --> V{"Tanda tangan / token valid?"}
    V -->|"Tidak"| E["PaymentVerificationException → 401"]
    V -->|"Ya"| P["PaymentProcessor::applyStatus"]
```

### 6.2 Sequence — Checkout Midtrans / Xendit

```mermaid
sequenceDiagram
    participant C as PaymentController
    participant R as PaymentGatewayResolver
    participant G as Gateway Adapter
    participant API as API Gateway
    participant D as Database

    C->>R: default()
    R->>R: Baca config payments.driver
    R-->>C: Instance gateway
    C->>G: create(payment)
    G->>API: POST Snap / Invoice
    API-->>G: token/url + metadata
    G-->>C: reference, checkout_url, instructions, metadata, expires_at
    C->>D: Update payment transaction
```

### 6.3 Sequence — Webhook & verifikasi

```mermaid
sequenceDiagram
    participant G as Gateway
    participant W as PaymentWebhookController
    participant A as Gateway Adapter
    participant API as Status API
    participant P as PaymentProcessor

    G->>W: POST /payments/webhook?gateway=x
    W->>W: Validasi nama driver
    W->>A: parseWebhook(request)
    A->>A: Cek signature / x-callback-token
    alt Tidak valid
        A-->>W: PaymentVerificationException
        W-->>G: HTTP 401
    else Valid
        A->>API: GET status pembayaran (Midtrans)
        API-->>A: Status terbaru
        A-->>W: reference, status, payload
        W->>P: applyStatus(status, payload)
        P-->>W: Payment terbaru
        W-->>G: JSON status
    end
```

### 6.4 Class diagram

```mermaid
classDiagram
    class PaymentGateway {
        <<interface>>
        +create(payment) array
        +parseWebhook(request) array
        +fetchStatus(payment) string
    }
    class ManualGateway {
        +transferInstructions()
        +ewalletInstructions()
        +qrisInstructions()
        +virtualAccountInstructions()
    }
    class MidtransGateway {
        +snapUrl()
        +apiUrl()
        +mapStatus()
    }
    class XenditGateway {
        +mapStatus()
    }
    class PaymentGatewayResolver {
        +default()
        +for(driver)
        +drivers()
        +isConfigured(driver)
    }
    class PaymentVerificationException {
        <<RuntimeException>>
    }
    PaymentGateway <|.. ManualGateway
    PaymentGateway <|.. MidtransGateway
    PaymentGateway <|.. XenditGateway
    PaymentGatewayResolver --> PaymentGateway: memilih
    PaymentWebhookController --> PaymentVerificationException: 401
```

### 6.5 State — Parsing webhook

```mermaid
stateDiagram-v2
    [*] --> Terima: POST webhook
    Terima --> Ditolak: token/signature salah
    Terima --> Valid: token/signature benar
    Valid --> CekStatusAPI: Midtrans
    CekStatusAPI --> EventValid: status didapat
    Valid --> EventValid: Xendit / manual
    EventValid --> Proses: applyStatus
    Proses --> Selesai: idempoten/transisi
    Ditolak --> [*]: HTTP 401
```

## 7. Penanganan Error

| Kondisi | Respons |
|---|---|
| Driver tidak dikenal di `?gateway=` | HTTP 400 JSON (`Gateway tidak dikenal.`) |
| Signature/token salah | HTTP 401 |
| Event webhook null / format tidak dikenal | HTTP 422 |
| `reference` pada webhook tidak ditemukan | HTTP 404 |
| Exception tak terduga | HTTP 500 + log |
| Koneksi gateway gagal | `RuntimeException` → checkout ditandai `failed`, stok dilepas |
| Kredensial belum ada | Alert di halaman checkout (tetap bisa mode manual) |

## 8. Pengujian

- `tests/Feature/PaymentFlowTest.php` — webhook Xendit token salah → 401; token benar → `success`; duplikat `EXPIRED` → stok kembali sekali.

**Perlu ditambah (M2):** test Midtrans signature `hash_equals`, `mapStatus`, `fraud_status=challenge`, Xendit token, `fetchStatus`, dan webhook dengan `?gateway=` berbeda.

## 9. Utang Teknis Terkait

| ID | Masalah | Milestone |
|---|---|---|
| DEBT-07 | `fetchStatus()` Xendit pakai `reference`, bukan `metadata['invoice_id']` | M2 |
| DEBT-08 | MidtransNotification URL belum dikirim saat `create()` | M2 |
| DEBT-09 | Webhook tidak memfilter `gateway` saat mencari transaksi | M2 |
| DEBT-10 | `create()` di luar DB transaction | M2 |
| DEBT-14 | Webhook belum ada rate limiting | M6 |

## 10. Checklist Agen & Riwayat Perubahan

- [x] Membaca `agent/blueprint.md`
- [x] Manual penggunaan (mode manual, Midtrans, Xendit) ditulis
- [x] UML (use case, sequence, class, state) ditulis
- [x] Kontrak & pemetaan status diverifikasi dari kode gateway

| Tanggal | Agen | Perubahan |
|---|---|---|
| 2026-11-23 | Agen dokumentasi | Dokumen awal modul M-GW |
| 2026-12-04 | Agen dokumentasi | Audit: pisahkan respons webhook `422` (event null) dan `404` (reference tidak ditemukan) |
