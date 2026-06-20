-- Database: material_req
CREATE DATABASE IF NOT EXISTS material_req;
USE material_req;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin','supervisor','manager','karyawan','storekeeper','purchasing') NOT NULL DEFAULT 'karyawan',
    departemen VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: items (master barang)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS items (
    id INT(11) NOT NULL AUTO_INCREMENT,
    kode_barang VARCHAR(50) NOT NULL UNIQUE,
    nama_barang VARCHAR(200) NOT NULL,
    spesifikasi TEXT DEFAULT NULL,
    satuan VARCHAR(50) DEFAULT NULL,
    stok INT(11) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: material_requests
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS material_requests (
    id INT(11) NOT NULL AUTO_INCREMENT,
    no_request VARCHAR(50) NOT NULL UNIQUE,
    user_id INT(11) NOT NULL,
    item_id INT(11) DEFAULT NULL,
    nama_barang VARCHAR(200) NOT NULL,
    spesifikasi TEXT DEFAULT NULL,
    jumlah INT(11) NOT NULL,
    satuan VARCHAR(50) DEFAULT NULL,
    tanggal_kebutuhan DATE DEFAULT NULL,
    tujuan_penggunaan TEXT DEFAULT NULL,
    keterangan TEXT DEFAULT NULL,
    status ENUM('draft','pending_supervisor','pending_manager','approved','rejected','completed') NOT NULL DEFAULT 'draft',
    catatan_penolakan TEXT DEFAULT NULL,
    supervisor_id INT(11) DEFAULT NULL,
    supervisor_note TEXT DEFAULT NULL,
    supervisor_at DATETIME DEFAULT NULL,
    manager_id INT(11) DEFAULT NULL,
    manager_note TEXT DEFAULT NULL,
    manager_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY user_id (user_id),
    KEY supervisor_id (supervisor_id),
    KEY manager_id (manager_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: purchase_requisitions
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS purchase_requisitions (
    id INT(11) NOT NULL AUTO_INCREMENT,
    mr_id INT(11) NOT NULL,
    no_pr VARCHAR(50) NOT NULL UNIQUE,
    storekeeper_id INT(11) NOT NULL,
    catatan TEXT DEFAULT NULL,
    status ENUM('pending','dipesan','diterima') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY mr_id (mr_id),
    KEY storekeeper_id (storekeeper_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: purchase_orders
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS purchase_orders (
    id INT(11) NOT NULL AUTO_INCREMENT,
    pr_id INT(11) NOT NULL,
    no_po VARCHAR(50) NOT NULL UNIQUE,
    vendor VARCHAR(200) NOT NULL,
    harga DECIMAL(15,2) DEFAULT NULL,
    status ENUM('dikirim','diterima') NOT NULL DEFAULT 'dikirim',
    purchasing_id INT(11) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY pr_id (pr_id),
    KEY purchasing_id (purchasing_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: stock_history
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS stock_history (
    id INT(11) NOT NULL AUTO_INCREMENT,
    item_id INT(11) NOT NULL,
    mr_id INT(11) DEFAULT NULL,
    tipe ENUM('keluar','masuk','penyesuaian') NOT NULL DEFAULT 'keluar',
    jumlah INT(11) NOT NULL,
    stok_sebelum INT(11) NOT NULL DEFAULT 0,
    stok_sesudah INT(11) NOT NULL DEFAULT 0,
    keterangan TEXT DEFAULT NULL,
    created_by INT(11) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY item_id (item_id),
    KEY mr_id (mr_id),
    KEY created_by (created_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Seed data: default users (password: 123456)
-- --------------------------------------------------------
INSERT INTO users (username, password, nama_lengkap, role, departemen) VALUES
('admin', '$2y$10$/K73P8hw0CPD7kNr21JQWeWBoFOfTpUXKE4GOKzj3ZUYjlzYnrLLy', 'Administrator', 'admin', 'IT'),
('supervisor', '$2y$10$/K73P8hw0CPD7kNr21JQWeWBoFOfTpUXKE4GOKzj3ZUYjlzYnrLLy', 'Supervisor Produksi', 'supervisor', 'Produksi'),
('manager', '$2y$10$/K73P8hw0CPD7kNr21JQWeWBoFOfTpUXKE4GOKzj3ZUYjlzYnrLLy', 'Manager Operasional', 'manager', 'Operasional'),
('karyawan', '$2y$10$/K73P8hw0CPD7kNr21JQWeWBoFOfTpUXKE4GOKzj3ZUYjlzYnrLLy', 'Karyawan Produksi', 'karyawan', 'Produksi'),
('storekeeper', '$2y$10$/K73P8hw0CPD7kNr21JQWeWBoFOfTpUXKE4GOKzj3ZUYjlzYnrLLy', 'Penjaga Gudang', 'storekeeper', 'Gudang'),
('purchasing', '$2y$10$/K73P8hw0CPD7kNr21JQWeWBoFOfTpUXKE4GOKzj3ZUYjlzYnrLLy', 'Purchasing Officer', 'purchasing', 'Procurement');

-- --------------------------------------------------------
-- Seed data: sample items
-- --------------------------------------------------------
INSERT INTO items (kode_barang, nama_barang, spesifikasi, satuan, stok) VALUES
('BRG-001', 'Baut M10', 'Baut stainless steel M10 x 50mm', 'pcs', 500),
('BRG-002', 'Mur M10', 'Mur stainless steel M10', 'pcs', 500),
('BRG-003', 'Minyak Pelumas', 'Minyak pelumas grade A 1 liter', 'botol', 20),
('BRG-004', 'Kabel Listrik 2.5mm', 'Kabel NYA 2.5mm per rol 50m', 'rol', 10),
('BRG-005', 'Cat Epoxy', 'Cat epoxy 5kg warna abu-abu', 'kaleng', 5),
('BRG-006', 'Safety Gloves', 'Sarung tangan safety ukuran L', 'pasang', 30),
('BRG-007', 'Masker N95', 'Masker N95 respirator', 'box', 15),
('BRG-008', 'Pipa PVC 1/2 inch', 'Pipa PVC 1/2 inch x 4 meter', 'batang', 25);
