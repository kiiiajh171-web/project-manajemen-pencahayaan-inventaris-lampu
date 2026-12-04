# Modul: Pengguna & Pengaturan Profil

> Status: **Aktif** · Kode: **M-USER** · Terakhir diperbarui: 2026-11-23
> Dokumen terkait: [blueprint](blueprint.md), [autentikasi](autentikasi.md)

## 1. Tujuan Bisnis & Aktor

Mengelola akun pengguna sistem (Admin/Kasir) oleh Admin, dan memungkinkan setiap pengguna
mengubah profilnya sendiri. Hak akses dibedakan hanya untuk verifikasi pembayaran dan
pengelolaan user.

| Aktor | Hak |
|---|---|
| Admin | `users.index`, `users.store`, `users.update`, `users.destroy` |
| Admin & Kasir | `settings.index`, `settings.update` (profil sendiri) |

> ⚠️ **Implementasi saat ini (DEBT-20):** route `users.*` hanya dilindungi middleware `auth`.
> Belum ada pemeriksaan `role === 'admin'` di `UserController`, sehingga **kasir secara teknis
> dapat membuka dan mengubah pengguna**. Tabel di atas adalah aturan bisnis yang dituju;
> perbaikan dijadwalkan pada M6. Jangan menulis bahwa kasir sudah diblokir.

## 2. File Kode Sumber

| Path | Peran |
|---|---|
| `app/Http/Controllers/UserController.php` | CRUD pengguna |
| `app/Http/Controllers/SettingController.php` | Profil pengguna yang sedang login |
| `app/Models/User.php` | `name`, `username`, `email`, `password` (hashed), `role` |
| `database/seeders/DatabaseSeeder.php` | Akun default `admin123` & `kasir123` |
| `database/factories/UserFactory.php` | Factory test (belum mengisi `username`/`role` — DEBT-11) |
| `resources/views/users/index.blade.php` | Tabel + modal tambah/edit |
| `resources/views/settings/index.blade.php` | Form profil |

## 3. Route & Kontrak Endpoint

| Method | URI | Nama | Akses | Keterangan |
|---|---|---|---|---|
| GET | `/users` | `users.index` | Auth (belum dibatasi role — DEBT-20) | Daftar pengguna |
| POST | `/users` | `users.store` | Auth (belum dibatasi role — DEBT-20) | Tambah pengguna |
| PUT | `/users/{user}` | `users.update` | Auth (belum dibatasi role — DEBT-20) | Edit pengguna |
| DELETE | `/users/{user}` | `users.destroy` | Auth (belum dibatasi role — DEBT-20) | Hapus pengguna (ditolak untuk akun sendiri) |
| GET | `/settings` | `settings.index` | Auth | Form profil sendiri |
| PUT | `/settings` | `settings.update` | Auth | Simpan profil sendiri |

> Catatan: otorisasi berbasis role belum terpusat (DEBT-14) dan `users.*` belum dibatasi
> sama sekali (DEBT-20). Menu **Pengguna** juga tampil di sidebar untuk semua peran.

## 4. Manual Penggunaan

### 4.1 Menambah pengguna (Admin)
1. Buka menu **Sistem → Pengguna** (`/users`).
2. Klik **Tambah Pengguna** → modal berisi:
   - **Nama** (wajib), **Username** (wajib, unik), **Email** (wajib, unik),
   - **Role**: `admin` atau `cashier`,
   - **Password** (wajib).
3. Klik **Simpan**. Password disimpan ter-hash.

### 4.2 Mengubah pengguna (termasuk akun admin)
1. Klik **Edit** pada baris pengguna → modal edit.
2. Ubah field yang diperlukan: **Nama**, **Username**, **Email**, **Role** (`admin`/`cashier`).
   Kolom **Password Baru** boleh dikosongkan jika password tidak diubah.
3. Klik **Simpan Perubahan**.
4. **Akun admin boleh diedit**, termasuk oleh admin sendiri. Username/email yang tidak diubah
   tidak memicu error "sudah digunakan" karena validasi `unique` mengabaikan ID user tersebut.
5. Modal edit berada di luar `<tbody>` dan memakai `old()` (perbaikan DEBT-12, 2026-11-23).

### 4.3 Menghapus pengguna
1. Klik **Hapus** → konfirmasi dialog.
2. Tombol **Hapus** disembunyikan untuk akun yang sedang login; controller juga menolak penghapusan akun sendiri.

### 4.4 Mengubah profil sendiri
1. Buka menu **Sistem → Pengaturan** (`/settings`).
2. Ubah **Nama**, **Username**, **Email**.
3. Isi **Password Baru** + **Konfirmasi Password** hanya jika ingin mengganti password.
4. Klik **Simpan Pengaturan**.

## 5. Aturan Bisnis & Validasi

| Aturan | Detail |
|---|---|
| Role | Hanya `admin` atau `cashier` |
| Unik | `username` & `email` unik, dengan `ignore` ID saat edit |
| Password | Disimpan dengan cast `hashed`; edit boleh kosong |
| Dilarang | Menghapus akun sendiri. **Edit akun admin diizinkan** (termasuk edit akun sendiri) |
| Email | Format email valid; dinormalisasi (lowercase di `Supplier`, pola serupa) |
| Otorisasi | Saat ini inline berbasis `role` hanya untuk `payments.confirm`/`fail` (DEBT-14); `users.*` **tidak** memeriksa role (DEBT-20) |

## 6. UML

> **Catatan:** diagram use case di bawah menggambarkan **aturan bisnis target** (hanya Admin
> yang mengelola pengguna). Pada kode saat ini belum ada pembatas role untuk `users.*`
> (DEBT-20), jadi aktor Kasir secara teknis juga dapat menjalankan aksi tersebut.

### 6.1 Use Case

```mermaid
flowchart LR
    A["Admin"] --> UC1["Lihat daftar user"]
    A --> UC2["Tambah user"]
    A --> UC3["Edit user"]
    A --> UC4["Hapus user"]
    U["Admin / Kasir"] --> UC5["Ubah profil sendiri"]
    UC2 --> V["Validasi unik + role"]
    UC3 --> V
    UC4 --> C{"Akun sendiri?"}
    C -->|"Ya"| R["Tolak"]
    C -->|"Tidak"| OK["Hapus"]
    UC5 --> S["SettingController"]
    V --> DB[("users")]
    S --> DB
```

### 6.2 Sequence — Tambah pengguna

```mermaid
sequenceDiagram
    participant A as Admin
    participant F as Modal users
    participant C as UserController
    participant D as Database users

    A->>F: Isi nama, username, email, role, password
    F->>C: POST /users
    C->>C: Validasi unique + role + password
    alt Valid
        C->>D: User::create(password hashed)
        C-->>F: Redirect /users + alert sukses
    else Gagal
        C-->>F: Redirect with errors
    end
```

### 6.3 Activity — Proteksi akun sendiri

```mermaid
flowchart TD
    A["Klik Hapus user"] --> B{"id == auth()->id()?"}
    B -->|"Ya"| C["Tombol disembunyikan / tolak"]
    B -->|"Tidak"| D{"Setuju hapus?"}
    D -->|"Batal"| E["Kembali"]
    D -->|"Ya"| F["Hapus user"]
    F --> G["Redirect + alert"]
```

### 6.4 Class diagram

```mermaid
classDiagram
    class User {
        +string name
        +string username
        +string email
        +enum role
        +sales()
    }
    class UserController {
        +index()
        +store()
        +update()
        +destroy()
    }
    class SettingController {
        +index()
        +update()
    }
    UserController --> User
    SettingController --> User
    User "1" --> "*" Sale
```

### 6.5 Sequence — Edit akun admin (diizinkan)

```mermaid
sequenceDiagram
    participant A as Admin
    participant F as Modal edit user
    participant C as UserController
    participant D as Database users

    A->>F: Klik Edit pada baris admin, ubah nama/role
    F->>C: PUT /users/{user}
    C->>C: Validasi unique dengan ignore ID user ini
    alt Username/email dikirim apa adanya
        C->>C: Unique lolos karena ID sendiri diabaikan
    else Username/email dipakai user lain
        C-->>F: Error validasi + old input
    end
    C->>D: user->update(data)
    D-->>C: Data tersimpan
    C-->>F: Redirect back + alert sukses
```

## 7. Penanganan Error

| Kondisi | Respons |
|---|---|
| Username/email duplikat | Error validasi pada field terkait |
| Role tidak dikenal | Error validasi `in:admin,cashier` |
| Hapus akun sendiri | Ditolak, alert error |
| Validasi modal user | Sudah memakai `old()`; error pertama tampil di alert global layout (DEBT-12 selesai) |

## 8. Pengujian

`tests/Feature/UserManagementTest.php` — 5 test (semua lulus):
1. admin dapat mengedit akun kasir termasuk role & password baru;
2. admin dapat mengedit **akun sendiri** tanpa error unique (username/email tetap sama);
3. edit dengan username duplikat ditolak;
4. modal edit dirender **di luar** `</tbody>` (regresi DEBT-12);
5. pengguna tidak dapat menghapus akun sendiri.

**Perlu ditambah (M6):** test akses kasir ke `users.*`, test update profil & password di `/settings`.

## 9. Utang Teknis Terkait

| ID | Masalah | Milestone |
|---|---|---|
| DEBT-11 | `UserFactory` tidak mengisi `username`/`role` | M1 |
| DEBT-12 | ~~Modal edit di dalam `<tbody>`, tanpa `old()`~~ **Selesai 2026-11-23** | ✅ Selesai |
| DEBT-14 | Otorisasi bukan middleware/Policy | M6 |
| DEBT-20 | `users.*` hanya memakai middleware `auth`; kasir dapat CRUD pengguna dan menu tampil untuk semua peran | M6 |

## 10. Checklist Agen & Riwayat Perubahan

- [x] Membaca `agent/blueprint.md`
- [x] Manual penggunaan ditulis
- [x] UML (use case, sequence, activity, class) ditulis
- [x] Aturan unik & proteksi akun diverifikasi dari controller
- [x] `UserManagementTest` lulus (5 test) + Pint dijalankan

| Tanggal | Agen | Perubahan |
|---|---|---|
| 2026-11-23 | Agen dokumentasi | Dokumen awal modul M-USER |
| 2026-11-23 | Agen dokumentasi | Konfirmasi admin boleh diedit; DEBT-12 selesai; tambah test & UML edit admin |
| 2026-12-04 | Agen dokumentasi | Audit: dokumentasikan celah otorisasi `users.*` (DEBT-20), tegaskan bahwa kasir belum diblokir di kode dan UML adalah target |
