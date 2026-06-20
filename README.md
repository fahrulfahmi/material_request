# Material Request Management System

Aplikasi berbasis web untuk mengelola permintaan material/barang oleh karyawan serta monitoring stok barang secara terintegrasi.

## Fitur Utama

* Login dan manajemen pengguna
* Pengajuan Material Request oleh karyawan
* Persetujuan (approval) permintaan material
* Manajemen data material
* Monitoring stok barang
* Riwayat permintaan material
* Export data ke format Excel dan CSV
* Responsive untuk desktop dan mobile

## Role Pengguna

| Role        | Deskripsi                                    |
| ----------- | -------------------------------------------- |
| Admin       | Mengelola data pengguna dan material         |
| Karyawan    | Membuat permintaan material                  |
| Supervisor  | Melakukan verifikasi dan approval permintaan |
| Manager     | Menyetujui permintaan material               |
| Storekeeper | Mengelola stok dan distribusi barang         |

## Teknologi

* PHP Native
* MySQL
* Bootstrap
* JavaScript
* HTML & CSS

## Instalasi

1. Clone repository:

```bash
git clone https://github.com/username/material-request-system.git
```

2. Import database:

* Buat database baru pada MySQL
* Import file SQL yang tersedia pada folder database

3. Konfigurasi koneksi database pada file:

```php
config/database.php
```

4. Jalankan aplikasi melalui browser:

```text
http://localhost/material-request-system
```

## Struktur Database

* users
* materials
* material_requests
* approvals
* stock_history

## Tujuan Sistem

Sistem ini dibuat untuk membantu proses pengelolaan permintaan material secara digital sehingga proses pengajuan, persetujuan, dan monitoring stok dapat dilakukan dengan lebih efektif dan terdokumentasi.
