<?php
$allowed_roles = ['storekeeper', 'admin'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$format = $_GET['format'] ?? 'xls';

$histories = $pdo->query("SELECT sh.*, i.kode_barang, i.nama_barang, i.satuan, u.nama_lengkap, mr.no_request 
    FROM stock_history sh 
    LEFT JOIN items i ON sh.item_id = i.id 
    LEFT JOIN users u ON sh.created_by = u.id 
    LEFT JOIN material_requests mr ON sh.mr_id = mr.id 
    ORDER BY sh.created_at DESC")->fetchAll();

if ($format === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="histori_stok_' . date('Ymd') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Waktu', 'Kode Barang', 'Nama Barang', 'Tipe', 'Jumlah', 'Satuan', 'Stok Sebelum', 'Stok Sesudah', 'No MR', 'Keterangan', 'Oleh']);
    foreach ($histories as $h) {
        fputcsv($output, [
            $h['created_at'],
            $h['kode_barang'],
            $h['nama_barang'],
            $h['tipe'],
            $h['jumlah'],
            $h['satuan'],
            $h['stok_sebelum'],
            $h['stok_sesudah'],
            $h['no_request'],
            $h['keterangan'],
            $h['nama_lengkap']
        ]);
    }
    fclose($output);
    exit;
}

header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="histori_stok_' . date('Ymd') . '.xls"');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Histori Stok</title></head>
<body>
<table border="1" cellpadding="4" cellspacing="0" style="border-collapse:collapse;">
    <tr style="background:#2c3e50;color:#fff;font-weight:bold;">
        <th>Waktu</th><th>Kode Barang</th><th>Nama Barang</th><th>Tipe</th><th>Jumlah</th><th>Satuan</th><th>Stok Sebelum</th><th>Stok Sesudah</th><th>No MR</th><th>Keterangan</th><th>Oleh</th>
    </tr>
    <?php foreach ($histories as $h): ?>
    <tr>
        <td><?= $h['created_at'] ?></td>
        <td><?= $h['kode_barang'] ?></td>
        <td><?= $h['nama_barang'] ?></td>
        <td><?= $h['tipe'] ?></td>
        <td><?= $h['jumlah'] ?></td>
        <td><?= $h['satuan'] ?></td>
        <td><?= $h['stok_sebelum'] ?></td>
        <td><?= $h['stok_sesudah'] ?></td>
        <td><?= $h['no_request'] ?></td>
        <td><?= $h['keterangan'] ?></td>
        <td><?= $h['nama_lengkap'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
