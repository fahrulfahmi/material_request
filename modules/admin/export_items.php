<?php
$allowed_roles = ['admin'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$format = $_GET['format'] ?? 'xls';
$items = $pdo->query("SELECT * FROM items ORDER BY kode_barang ASC")->fetchAll();

if ($format === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="data_barang_' . date('Ymd') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Kode Barang', 'Nama Barang', 'Spesifikasi', 'Satuan', 'Stok']);
    foreach ($items as $item) {
        fputcsv($output, [$item['kode_barang'], $item['nama_barang'], $item['spesifikasi'], $item['satuan'], $item['stok']]);
    }
    fclose($output);
    exit;
}

header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="data_barang_' . date('Ymd') . '.xls"');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Data Barang</title></head>
<body>
<table border="1" cellpadding="4" cellspacing="0" style="border-collapse:collapse;">
    <tr style="background:#2c3e50;color:#fff;font-weight:bold;">
        <th>Kode Barang</th><th>Nama Barang</th><th>Spesifikasi</th><th>Satuan</th><th>Stok</th>
    </tr>
    <?php foreach ($items as $item): ?>
    <tr>
        <td><?= $item['kode_barang'] ?></td>
        <td><?= $item['nama_barang'] ?></td>
        <td><?= $item['spesifikasi'] ?></td>
        <td><?= $item['satuan'] ?></td>
        <td><?= $item['stok'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
