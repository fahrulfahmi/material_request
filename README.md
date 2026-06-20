# Material Request System

Sistem informasi pengajuan dan approval permintaan barang (Material Request) berbasis web dengan alur kerja multi-level (karyawan → supervisor → manager → gudang → purchasing).

## Fitur

- **Multi-level Approval** — Karyawan membuat MR, Supervisor mereview, Manager menyetujui anggaran
- **Validasi Stok Otomatis** — Gudang memproses MR; jika stok cukup otomatis dikurangkan, jika tidak cukup dibuat Purchase Requisition
- **Riwayat Stok** — Setiap mutasi barang tercatat (keluar/masuk/penyesuaian)
- **Purchase Requisition & Order** — Alur pembelian dari PR hingga PO
- **Export XLS/CSV** — Data barang, stok, MR, dan histori approval dapat diexport
- **Responsive** — Sidebar offcanvas di mobile, table horizontal scroll
- **Role-based Access** — 6 role dengan hak akses masing-masing

## Role & Alur Approval

| Role | Tugas Utama |
|------|-------------|
| **Admin** | Kelola user & barang |
| **Karyawan** | Buat MR baru |
| **Supervisor** | Approve/reject MR level pertama |
| **Manager** | Approve/reject MR level kedua (anggaran) |
| **Storekeeper** | Proses gudang (keluarkan stok / buat PR) |
| **Purchasing** | Buat PO & update status penerimaan |

**Alur Status:** `draft → pending_supervisor → pending_manager → approved → completed`

## Persyaratan

- PHP 8.0+
- MySQL / MariaDB
- XAMPP / Laragon / server sejenis

## Instalasi

1. Clone repositori ke `C:\xampp\htdocs\`:
   ```bash
   git clone https://github.com/username/repo.git material-req
   ```

2. Import database:
   - Buka phpMyAdmin
   - Buat database `material_req`
   - Import `database/material_req.sql`

3. Sesuaikan konfigurasi di `config/database.php` jika perlu

4. Jalankan di browser: `http://localhost/material-req/`

## Akun Demo

| Username | Password | Role |
|----------|----------|------|
| admin | 123456 | Administrator |
| supervisor | 123456 | Supervisor |
| manager | 123456 | Manager |
| karyawan | 123456 | Karyawan |
| storekeeper | 123456 | Storekeeper |
| purchasing | 123456 | Purchasing |

## Struktur Database

- `users` — Data pengguna
- `items` — Master barang dengan stok
- `material_requests` — Pengajuan permintaan barang
- `purchase_requisitions` — Permintaan pembelian (dari gudang)
- `purchase_orders` — Pesanan pembelian (oleh purchasing)
- `stock_history` — Riwayat mutasi stok
