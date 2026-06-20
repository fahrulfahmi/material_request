-- Migration: Add item_id to material_requests + create stock_history
-- Run this if you already have the database imported

ALTER TABLE material_requests ADD COLUMN item_id INT(11) DEFAULT NULL AFTER user_id;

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
