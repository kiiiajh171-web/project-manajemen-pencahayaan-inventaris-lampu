# Prosedur: Backup & Restore Database LUMINA

> Status: **Prosedur operasional** · Terakhir diperbarui: 2026-11-23
> Dokumen terkait: [blueprint](blueprint.md)

## 1. Tujuan

Menyimpan salinan database `lampu_database` ke file SQL agar data dapat dipulihkan saat
terjadi kerusakan, salah update, atau migrasi. File backup disimpan di `storage/backups/`.

## 2. Lokasi & Konvensi

| Item | Nilai |
|---|---|
| Database aktif | `lampu_database` (MySQL/MariaDB di `127.0.0.1:3306`) |
| Folder backup | `storage/backups/` |
| Nama file | `lampu_database_YYYY-MM-DD_HH-mm-ss.sql` |
| Kredensial | Dibaca dari `.env` (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) |
| Binary dump | `C:\xampp\mysql\bin\mysqldump.exe` |
| Backup terakhir | `storage/backups/lampu_database_2026-11-23_02-29-01.sql` (87.721 byte, 14 tabel) |

> **Aturan:** jangan pernah menaruh password di baris perintah atau meng-commit file `.env`.
> Gunakan file opsi sementara (`--defaults-extra-file`) lalu hapus setelah selesai.

## 3. Manual Penggunaan

### 3.1 Membuat backup
1. Pastikan XAMPP/MySQL berjalan dan `.env` berisi kredensial yang benar.
2. Jalankan perintah dump dengan opsi:
   ```text
   mysqldump --defaults-extra-file=<file-opsi-sementara> --single-transaction --routines --triggers --hex-blob lampu_database > storage/backups/lampu_database_<timestamp>.sql
   ```
3. File opsi sementara berisi:
   ```ini
   [client]
   host=127.0.0.1
   port=3306
   user=<DB_USERNAME>
   password=<DB_PASSWORD>
   ```
4. Hapus file opsi sementara setelah dump selesai.
5. Verifikasi: file berisi `CREATE TABLE` untuk 14 tabel dan `INSERT INTO users` /
   `INSERT INTO payment_transactions`.

### 3.2 Memulihkan (restore)
1. **Hentikan aplikasi** atau pastikan tidak ada transaksi berjalan.
2. Buat backup terlebih dahulu dari kondisi saat ini (§3.1) sebagai pengaman.
3. Jalankan:
   ```text
   mysql --defaults-extra-file=<file-opsi-sementara> lampu_database < storage/backups/lampu_database_<timestamp>.sql
   ```
4. Jalankan `php artisan config:clear` dan `php artisan optimize:clear`.
5. Verifikasi data dengan `php artisan boost:mcp` / query baca saja, misalnya
   `SELECT COUNT(*) FROM users` dan `SELECT COUNT(*) FROM payment_transactions`.

### 3.3 Pemeriksaan cepat
- Ukuran file tidak 0 byte.
- `mysqldump` keluar dengan exit code `0` dan tanpa pesan error.
- Jumlah `CREATE TABLE` = 14 (termasuk `users`, `sales`, `lamps`, `payment_transactions`).

## 4. UML

### 4.1 Activity — Backup

```mermaid
flowchart TD
    A["Mulai backup"] --> B["Baca DB_* dari .env"]
    B --> C["Buat file opsi sementara"]
    C --> D["Jalankan mysqldump"]
    D --> E{"Exit code = 0?"}
    E -->|"Tidak"| F["Tampilkan error, hentikan"]
    E -->|"Ya"| G["Simpan .sql ke storage/backups"]
    G --> H["Hapus file opsi sementara"]
    H --> I["Verifikasi jumlah tabel & data"]
    I --> J["Selesai"]
```

### 4.2 Sequence — Backup

```mermaid
sequenceDiagram
    participant O as Operator / Agen
    participant E as File .env
    participant T as File opsi sementara
    participant M as mysqldump
    participant F as File backup .sql

    O->>E: Baca DB_HOST, DB_PORT, DB_USERNAME, DB_PASSWORD
    E-->>O: Nilai kredensial
    O->>T: Tulis [client] + kredensial
    O->>M: Jalankan dump dengan --defaults-extra-file
    M-->>F: Tulis skema + data mentah
    M-->>O: Exit code 0
    O->>T: Hapus file sementara
    O->>F: Verifikasi isi & ukuran
```

## 5. Checklist Agen

- [x] Membaca `agent/blueprint.md`
- [x] Manual backup & restore ditulis
- [x] UML (activity & sequence) ditulis
- [x] Kredensial tidak ditampilkan / tidak ditulis di perintah

| Tanggal | Agen | Perubahan |
|---|---|---|
| 2026-11-23 | Agen dokumentasi | Prosedur awal + backup `lampu_database_2026-11-23_02-29-01.sql` |
