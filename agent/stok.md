# Modul: Manajemen Stok Gudang

> Status: **Aktif** · Kode: **M-STOCK** · Terakhir diperbarui: 2026-11-26
> Dokumen terkait: [blueprint](blueprint.md), [master data](master-data.md), [penjualan](penjualan.md), [pembayaran](pembayaran.md)

## 1. Tujuan Bisnis & Aktor

Mencatat setiap pergerakan stok secara auditabel (`stock_before → stock_after`) dan menjaga
ketersediaan barang. Stok berkurang otomatis saat penjualan tunai maupun reservasi checkout;
modul ini menangani transaksi manual **masuk**, **keluar**, dan **penyesuaian**.

Aktor: **Admin** dan **Kasir**.

## 2. File Kode Sumber

| Path | Peran |
|---|---|
| `app/Http/Controllers/StockController.php` | `index()` (2 paginasi), `store()` (transaksi + lock) |
| `app/Http/Requests/StockTransactionRequest.php` | Validasi tipe, quantity, new_stock |
| `app/Models/StockTransaction.php` | Relasi `lamp()`, `user()`, cast tanggal |
| `app/Models/Lamp.php` | Scope `lowStock()`, accessor `is_low_stock` |
| `app/Providers/AppServiceProvider.php` | Notifikasi stok menipis global |
| `database/migrations/2026_11_17_175922_create_stock_transactions_table.php` | Schema mutasi stok |
| `resources/views/stock/index.blade.php` | Dua panel: persediaan & riwayat + modal transaksi |

## 3. Route & Kontrak Endpoint

| Method | URI | Nama | Keterangan |
|---|---|---|---|
| GET | `/stock` | `stock.index` | Daftar stok + riwayat; filter `lamp_id`, `type`, `from`, `to` |
| POST | `/stock` | `stock.store` | Buat mutasi stok (`in`/`out`/`adjustment`) |

## 4. Manual Penggunaan

### 4.1 Melihat posisi stok
1. Buka menu **Operasional → Kelola Stok** (`/stock`).
2. Panel kiri **Persediaan Produk** menampilkan nama, stok saat ini, badge **Stok Menipis / Aman**; footer menampilkan total produk dan total stok.
3. Panel kanan **Riwayat Stok** menampilkan tanggal, produk, jenis (`in`, `out`, `adjustment`, `sale`), jumlah, dan `stok_before → stok_after`.

### 4.2 Filter riwayat
1. Pilih **Produk**, **Jenis Transaksi**, serta rentang **Dari**–**Sampai**.
2. Klik **Cari** (form GET). Gunakan paginasi di bawah tabel.

### 4.3 Mencatat mutasi stok
1. Klik tombol **Tambah Transaksi** untuk membuka modal.
2. Pilih **Produk** (opsi menampilkan stok saat ini).
3. Pilih **Jenis Transaksi**:
   - **Stok Masuk (`in`)** → isi **Jumlah**.
   - **Stok Keluar (`out`)** → isi **Jumlah**; tidak boleh melebihi stok tersedia.
   - **Penyesuaian (`adjustment`)** → isi **Stok Akhir** (`new_stock`); field Jumlah otomatis disembunyikan oleh JS `toggleStockFields()`.
4. Isi **Tanggal & Waktu** (default sekarang) dan **Keterangan** opsional.
5. Klik **Simpan Transaksi**. Sistem menyimpan `stock_before`, `stock_after`, dan nama user yang mencatat.

### 4.4 Menanggapi peringatan
- Badge di header menampilkan "N produk menipis"; banner global dari view composer muncul di semua halaman.
- Gunakan **Stok Masuk** untuk menambah barang, lalu cek bahwa badge berubah menjadi **Aman**.

> **Catatan UI (2026-11-26):** halaman mengikuti tema global `css/lumina.css` — kartu putih
> gading, tabel berheader abu-abu terang, badge stok lembut, dan modal transaksi dengan radius 18px.
> Alur dan validasi tidak berubah.

## 5. Aturan Bisnis & Validasi

| Aturan | Detail |
|---|---|
| Tipe transaksi | `in`, `out`, `adjustment` (tipe `sale` dibuat otomatis oleh penjualan/checkout) |
| Field dinamis | `quantity` wajib untuk `in`/`out`; `new_stock` wajib untuk `adjustment` |
| Stok keluar | Ditolak jika `quantity > stock` (validasi FormRequest + pengecekan ulang di controller) |
| Concurrency | `DB::transaction` + `Lamp::lockForUpdate()` sebelum ubah stok |
| Audit | Setiap mutasi menulis `stock_before`, `stock_after`, `user_id`, `transaction_date` |
| Flag UI | `lowStockAlert` saat stok turun ke/minimum; `just_dropped` saat baru saja turun |
| Stok menipis | `stock <= minimum_stock` |

## 6. UML

### 6.1 Use Case

```mermaid
flowchart LR
    A["Admin / Kasir"] --> UC1["Lihat daftar stok"]
    A --> UC2["Lihat riwayat mutasi"]
    A --> UC3["Stok masuk"]
    A --> UC4["Stok keluar"]
    A --> UC5["Penyesuaian stok"]
    A --> UC6["Lihat notifikasi menipis"]
    UC3 --> R["StockTransactionRequest"]
    UC4 --> R
    UC5 --> R
    R --> C["StockController::store"]
    C --> DB[("lamps + stock_transactions")]
    C --> AL["Alert low stock"]
```

### 6.2 Sequence — Catat stok keluar

```mermaid
sequenceDiagram
    participant U as Admin
    participant F as Modal stock
    participant R as StockTransactionRequest
    participant C as StockController
    participant L as Lamp Model
    participant T as StockTransaction
    participant D as Database

    U->>F: Pilih lampu, type=out, quantity
    F->>R: POST /stock
    R->>R: Cek quantity <= stok
    alt Tidak cukup
        R-->>F: Error validasi
    else Cukup
        R->>C: store(data)
        C->>D: BEGIN + lockForUpdate(lamp)
        C->>L: Cek ulang stok
        C->>L: Update stock = before - quantity
        C->>T: create(before, after, type=out)
        C->>D: COMMIT
        C-->>F: Redirect + alert sukses/low stock
    end
```

### 6.3 State — Posisi stok

```mermaid
stateDiagram-v2
    [*] --> Aman: stok dibuat
    Aman --> Menipis: stok <= minimum_stock
    Menipis --> Aman: stok masuk / adjustment
    Aman --> Aman: stok keluar masih aman
    Menipis --> Menipis: stok keluar lagi
```

### 6.4 Class / ER ringkas

```mermaid
erDiagram
    LAMPS ||--o{ STOCK_TRANSACTIONS : "memiliki mutasi"
    USERS ||--o{ STOCK_TRANSACTIONS : "mencatat"
    LAMPS {
        bigint id PK
        int stock
        int minimum_stock
    }
    STOCK_TRANSACTIONS {
        bigint id PK
        bigint lamp_id FK
        bigint user_id FK
        enum type "in|out|adjustment|sale"
        int quantity
        int stock_before
        int stock_after
        datetime transaction_date
    }
```

## 7. Penanganan Error

| Kondisi | Respons |
|---|---|
| Stok keluar melebihi stok | Error validasi "Jumlah keluar melebihi stok tersedia." |
| `adjustment` tanpa `new_stock` | Error validasi `required_if` |
| Lampu tidak ditemukan | 404 saat route binding / query lock |
| Race condition dua transaksi | `lockForUpdate()` mencegah stok negatif |

## 8. Pengujian

- `tests/Feature/LuminaManagementTest.php` — stok `out` memicu alert & histori; seeder idempoten; halaman stok render.
- `tests/Feature/PaymentFlowTest.php` — reservasi & pelepasan stok saat checkout gagal.

**Perlu ditambah (M3):** test konkurensi lock, test `adjustment` ke 0, test filtered history.

## 9. Utang Teknis Terkait

| ID | Masalah | Milestone |
|---|---|---|
| DEBT-06 | Pembatalan `sales` tidak mengembalikan stok lewat modul ini | M3 |
| DEBT-18 | `expireOverdue()` count sebelum loop (efek ke audit stok) | M3 |

## 10. Checklist Agen & Riwayat Perubahan

- [x] Membaca `agent/blueprint.md`
- [x] Manual penggunaan ditulis
- [x] UML (use case, sequence, state, ER) ditulis
- [x] Aturan lock & audit diverifikasi dari controller

| Tanggal | Agen | Perubahan |
|---|---|---|
| 2026-11-23 | Agen dokumentasi | Dokumen awal modul M-STOCK |
| 2026-11-26 | Agen | Tema global `lumina.css` diterapkan (tanpa perubahan alur) |
| 2026-12-04 | Agen dokumentasi | Audit: samakan pesan validasi stok keluar dengan `StockTransactionRequest` |
