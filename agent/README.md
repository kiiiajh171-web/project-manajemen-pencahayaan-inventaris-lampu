# Indeks Dokumentasi LUMINA (untuk Agen & Pengembang)

> **Wajib dibaca sebelum bekerja.** Mulai dari [`blueprint.md`](blueprint.md), lalu dokumen
> modul yang terdampak. Setelah selesai, perbarui manual penggunaan + UML modul dan
> `blueprint.md` bila proses/status/milestone berubah.

Folder ini adalah **satu-satunya tempat dokumentasi** proyek. Folder `.agent/` **tidak
dipakai** — konvensi resmi repositori adalah `agent/` (lihat `AGENTS.md` dan `CLAUDE.md`).

## 1. Urutan membaca

```mermaid
flowchart LR
    A["Tugas masuk"] --> B["agent/blueprint.md"]
    B --> C["agent/README.md (indeks)"]
    C --> D["agent/{modul}.md terkait"]
    D --> E["Kode + test aktual"]
    E --> F["Implementasi"]
    F --> G["Update manual + UML modul"]
    G --> H{"Proses/milestone berubah?"}
    H -->|"Ya"| I["Update blueprint"]
    H -->|"Tidak"| J["Selesai"]
    I --> J
```

## 2. Peta dokumen

| Kode | Modul | Dokumen | Manual | UML | Status |
|---|---|---|---|---|---|
| – | Blueprint, proses bisnis, milestone, utang teknis | [`blueprint.md`](blueprint.md) | – | ✅ BP-01…BP-11 | Living |
| M-AUTH | Autentikasi & otorisasi | [`autentikasi.md`](autentikasi.md) | ✅ | ✅ | Aktif |
| M-DASH | Dashboard & notifikasi global | [`dashboard.md`](dashboard.md) | ✅ | ✅ | Aktif |
| M-MASTER | Lampu, kategori, supplier | [`master-data.md`](master-data.md) | ✅ | ✅ | Aktif |
| M-STOCK | Mutasi & posisi stok | [`stok.md`](stok.md) | ✅ | ✅ | Aktif |
| M-SALE | Penjualan tunai (kasir) | [`penjualan.md`](penjualan.md) | ✅ | ✅ | Aktif |
| M-PAY | Checkout & verifikasi pembayaran | [`pembayaran.md`](pembayaran.md) | ✅ | ✅ | Aktif |
| M-GW | Gateway Manual/Midtrans/Xendit | [`gateway-pembayaran.md`](gateway-pembayaran.md) | ✅ | ✅ | Aktif |
| M-REPORT | Laporan penjualan, stok, pembayaran | [`laporan.md`](laporan.md) | ✅ | ✅ | Aktif |
| M-USER | Pengguna & pengaturan profil | [`pengguna-dan-pengaturan.md`](pengguna-dan-pengaturan.md) | ✅ | ✅ | Aktif (DEBT-20) |
| M-CMP | Perbandingan produk | [`perbandingan-produk.md`](perbandingan-produk.md) | ✅ (target) | ✅ (target) | Backlog — rute belum ada |
| – | Backup & restore database | [`backup-database.md`](backup-database.md) | ✅ | ✅ | Prosedur |

## 3. Peta proses bisnis

| Kode | Proses | Dokumen rinci |
|---|---|---|
| BP-01 | Login, logout, otorisasi | [`autentikasi.md`](autentikasi.md) |
| BP-02 | Master data lampu/kategori/supplier | [`master-data.md`](master-data.md) |
| BP-03 | Mutasi stok masuk/keluar/penyesuaian | [`stok.md`](stok.md) |
| BP-04 | Penjualan tunai | [`penjualan.md`](penjualan.md) |
| BP-05 | Checkout + reservasi stok | [`pembayaran.md`](pembayaran.md) |
| BP-06 | Verifikasi webhook / manual / sync | [`pembayaran.md`](pembayaran.md), [`gateway-pembayaran.md`](gateway-pembayaran.md) |
| BP-07 | Kedaluwarsa otomatis `payments:expire` | [`pembayaran.md`](pembayaran.md) |
| BP-08 | Laporan penjualan/stok/pembayaran | [`laporan.md`](laporan.md) |
| BP-09 | Pengguna & profil | [`pengguna-dan-pengaturan.md`](pengguna-dan-pengaturan.md) |
| BP-10 | Statistik dashboard | [`dashboard.md`](dashboard.md) |
| BP-11 | Alur kerja harian end-to-end | [`blueprint.md`](blueprint.md#bp-11--alur-kerja-harian-end-to-end-kasir--admin) |

## 4. Aturan dokumentasi (ringkas)

1. **Sebelum kerja:** baca `blueprint.md` + dokumen modul. Jika modul belum punya dokumen,
   buat dari template di blueprint §9.
2. **Setelah kerja:** perbarui **manual penggunaan** dan **UML** (use case/activity/sequence/
   state/class sesuai kebutuhan) di `agent/{modul}.md`.
3. Perbarui `blueprint.md` bila proses bisnis, status, milestone, atau utang teknis berubah.
4. Catat perubahan di tabel **Riwayat Perubahan** dokumen terkait (tanggal, agen, ringkasan).
5. Jangan menulis dokumentasi di luar folder `agent/`.

## 5. Status audit (2026-12-04)

- Semua controller/model di `app/` sudah memiliki dokumen modul dengan manual + UML.
- Tidak ada modul kode yang belum terdokumentasi.
- Utang teknis yang masih terbuka tercatat di blueprint §7 (DEBT-01…DEBT-20).
- Prioritas berikutnya: M1 (stabilitas & kebersihan teknis), lalu M2 (integrasi gateway).

## 6. Mulai cepat

- Ingin tahu **cara pakai aplikasi**? Buka dokumen modul → bagian **Manual Penggunaan**.
- Ingin tahu **alur sistem**? Buka `blueprint.md` §6 (BP-01…BP-11) dan §5 (status/ER).
- Ingin tahu **yang harus dikerjakan berikutnya**? Buka `blueprint.md` §10 (roadmap M0–M6).
- Ingin tahu **risiko/utang teknis**? Buka `blueprint.md` §7.
