# Modul: Autentikasi & Otorisasi

> Status: **Aktif** · Kode: **M-AUTH** · Terakhir diperbarui: 2026-11-26
> Dokumen terkait: [blueprint](blueprint.md), [pengguna & pengaturan](pengguna-dan-pengaturan.md), [dashboard](dashboard.md)

## 1. Tujuan Bisnis & Aktor

Memberikan akses aman ke sistem LUMINA hanya bagi pengguna terdaftar, serta membedakan
hak akses antara **Admin** dan **Kasir**. Guest hanya bisa melihat halaman login dan
memanggil endpoint webhook pembayaran (dari server gateway).

| Aktor | Hak |
|---|---|
| Guest | `GET/POST /admin/login`, `POST /payments/webhook` |
| Kasir (`cashier`) | Seluruh modul operasional; **tidak boleh** verifikasi/manual gagal pembayaran dan mengelola user |
| Admin (`admin`) | Seluruh modul termasuk `payments.confirm`, `payments.fail`, `users.*` |

## 2. File Kode Sumber

| Path | Peran |
|---|---|
| `app/Http/Controllers/AdminAuthController.php` | `login()`, `authenticate()`, `dashboard()`, `logout()` |
| `app/Models/User.php` | Model autentikasi (`Authenticatable`), field `username`, `role` |
| `app/Models/Admin.php` | **Dead code** — tabel `admins` tidak ada (DEBT-17) |
| `config/auth.php` | Guard `web` → provider `users` → `App\Models\User` |
| `bootstrap/app.php` | `redirectGuestsTo('/admin/login')` |
| `resources/views/admin/login.blade.php` | Form login |
| `resources/views/layouts/admin.blade.php` | Tombol logout & nama user aktif |
| `routes/web.php` | Definisi rute publik & grup `auth` |

## 3. Route & Kontrak Endpoint

| Method | URI | Nama | Akses | Keterangan |
|---|---|---|---|---|
| GET | `/` | – | Publik | Redirect ke dashboard jika login, jika tidak ke login |
| GET | `/admin/login` | `admin.login` | Guest | Form login |
| POST | `/admin/login` | `admin.authenticate` | Publik | Proses kredensial |
| GET | `/admin/dashboard` | `admin.dashboard` | Auth | Dashboard (lihat `dashboard.md`) |
| POST | `/admin/logout` | `admin.logout` | Auth | Logout + regenerate session |

## 4. Manual Penggunaan

### 4.1 Prasyarat
- Akun sudah dibuat oleh Admin melalui modul [pengguna](pengguna-dan-pengaturan.md) atau seeder:
  `admin123` (admin) / `kasir123` (kasir).
- Session browser aktif dan CSRF token tersedia (form Blade).

### 4.2 Login
1. Buka alamat aplikasi (`/`). Sistem otomatis mengarahkan ke halaman **Masuk**.
2. Isi kolom **Username atau Email** — keduanya diterima (`AdminAuthController` mendeteksi format email).
3. Isi kolom **Password**. Klik tombol **Tampilkan** (ikon mata) untuk melihat teks; tombol
   berubah menjadi **Sembunyikan** saat kata sandi terlihat.
4. Klik **Masuk**.
5. Jika berhasil, sistem mengarahkan ke URL yang semula diminta (`redirect()->intended`) atau dashboard.
6. Jika gagal, halaman kembali ke form dengan pesan **"Username atau password salah!"** (alert `session('error')`).
7. Halaman login hanya menampilkan form masuk — **tidak ada** tautan "Kembali ke Data Lampu"
   (tautan tersebut dihapus 2026-11-26). Guest dialihkan ke dashboard setelah autentikasi, bukan ke data lampu.

> **Tampilan (2026-11-26, revisi 2):** kartu login putih gading `lumina-login-card` (radius 24px,
> bayangan lembut) di tengah latar interior ruangan modern yang buram — lampu gantung hangat dan
> meja kayu terang dari `public/images/lumina-interior-bg.svg`, diredupkan overlay gading.
> Logo adalah bohlam **filamen** kuning keemasan `#D97706` dengan pancaran minimalis, dipasangkan
> wordmark **LUMINA** serif tipis (Cormorant Garamond 300). Subjudul persis:
> `Masuk ke sistem manajemen pencahayaan LUMINA`. Kedua input memakai garis tepi amber lembut
> (`#E8CDA6`), tombol **Tampilkan/Sembunyikan** memuat ikon mata, tombol **Masuk** amber hangat.
> Label input tetap `login` dan `password`; action dan CSRF tidak berubah.

### 4.3 Logout
1. Klik nama/avatar di pojok kanan atas, lalu pilih **Logout** pada menu profil.
2. Session dihancurkan dan browser diarahkan ke `admin.login`.

### 4.4 Akses ditolak
- Kasir yang mencoba `POST /payments/{id}/confirm` atau `/fail` mendapat **HTTP 403**.
- Guest yang membuka halaman dalam grup `auth` otomatis diarahkan ke `/admin/login`.

## 5. Aturan Bisnis & Validasi

| Aturan | Detail |
|---|---|
| Identitas login | `login` bisa berupa `username` atau `email` |
| Password | Diverifikasi via `Auth::attempt`; disimpan dengan cast `hashed` |
| Session | `session()->regenerate()` saat login & logout untuk mencegah session fixation |
| Otorisasi admin | Inline: `auth()->user()?->role === 'admin'` (belum memakai Policy/Middleware — DEBT-14) |
| Webhook | Berada di luar grup `auth` dan dikecualikan CSRF: `validateCsrfTokens(except: ['payments/webhook'])` |
| Model aktif | `App\Models\User`, bukan `App\Models\Admin` |

## 6. UML

> Diagram di bawah tetap berlaku. Revisi UI 2026-11-26 hanya mengubah presentasi halaman login
> (latar, logo, tipografi, ikon mata, warna input); tidak ada perubahan actor, alur, atau state.

### 6.1 Use Case

```mermaid
flowchart LR
    G["Guest"] --> UC1["Buka halaman login"]
    G --> UC2["Kirim kredensial"]
    G --> UC3["Webhook gateway"]
    U["Kasir / Admin"] --> UC4["Lihat dashboard"]
    U --> UC5["Logout"]
    A["Admin"] --> UC6["Verifikasi pembayaran"]
    UC1 --> S["Sistem Autentikasi"]
    UC2 --> S
    UC4 --> S
    UC5 --> S
    S --> DB[("users + session")]
    UC6 --> AUTH{"role = admin?"}
    AUTH -->|"Ya"| OK["Izinkan"]
    AUTH -->|"Tidak"| DENY["HTTP 403"]
```

### 6.2 Sequence — Login

```mermaid
sequenceDiagram
    participant U as Pengguna
    participant B as Browser
    participant C as AdminAuthController
    participant A as Auth Guard
    participant D as Database users

    U->>B: Isi username/email + password
    B->>C: POST /admin/login
    C->>C: Deteksi email atau username
    C->>A: Auth::attempt(kredensial)
    A->>D: Query user + verify hash
    D-->>A: User ditemukan / tidak
    A-->>C: true / false
    alt Berhasil
        C->>B: regenerate session + redirect intended
        B-->>U: Dashboard admin
    else Gagal
        C->>B: redirect back dengan session error
        B-->>U: Alert kredensial tidak valid
    end
```

### 6.3 State — Session pengguna

```mermaid
stateDiagram-v2
    [*] --> Guest: awal
    Guest --> Authenticated: Auth::attempt sukses
    Guest --> Guest: attempt gagal
    Authenticated --> Guest: POST /admin/logout
    Authenticated --> Authenticated: akses modul operasional
```

### 6.4 Class diagram

```mermaid
classDiagram
    class User {
        +bigint id
        +string name
        +string username
        +string email
        +enum role
        +sales()
    }
    class AdminAuthController {
        +login()
        +authenticate()
        +dashboard()
        +logout()
    }
    class Authenticatable {
        +attempt()
        +logout()
    }
    Authenticatable <|-- User
    AdminAuthController --> User: autentikasi
```

## 7. Penanganan Error

| Kondisi | Respons |
|---|---|
| Kredensial salah | Redirect ke form login dengan `session('error')` |
| Belum login mengakses modul | Redirect ke `/admin/login` |
| Kasir verifikasi pembayaran | `abort(403)` / respons 403 |
| CSRF invalid pada form | HTTP 419 (kecuali webhook) |

## 8. Pengujian

- `tests/Feature/ExampleTest.php` — guest `/` redirect ke login.
- `tests/Feature/PaymentFlowTest.php` — render halaman login branded; kasir 403 saat `confirm`.
- `tests/Feature/LuminaManagementTest.php` — akses dashboard & statistik setelah login.

**Perlu ditambah (M1/M6):** test login email vs username, logout, redirect `intended`, rate limit login.

## 9. Utang Teknis Terkait

| ID | Masalah | Milestone |
|---|---|---|
| DEBT-14 | Otorisasi inline, bukan middleware/Policy; belum ada rate limit | M6 |
| DEBT-17 | `App\Models\Admin` dead code, tabel tidak ada | M1 |

## 10. Checklist Agen & Riwayat Perubahan

- [x] Membaca `agent/blueprint.md`
- [x] Manual penggunaan ditulis
- [x] UML (use case, sequence, state, class) ditulis
- [x] Rute dan aturan diverifikasi dari kode

| Tanggal | Agen | Perubahan |
|---|---|---|
| 2026-11-23 | Agen dokumentasi | Dokumen awal moduli M-AUTH |
| 2026-11-26 | Agen | Hapus tautan "Kembali ke Data Lampu"; desain ulang kartu login dan logo (tema `lumina.css`) |
| 2026-11-26 | Agen | Revisi login: latar interior buram, bohlam filamen, wordmark serif tipis, input amber, ikon mata pada tombol Tampilkan |
| 2026-12-04 | Agen dokumentasi | Audit: samakan pesan error login dengan kode (`Username atau password salah!`); catat celah otorisasi `users.*` (DEBT-20) |
