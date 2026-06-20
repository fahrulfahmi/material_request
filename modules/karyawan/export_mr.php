<?php
$allowed_roles = ['karyawan', 'supervisor', 'manager', 'storekeeper', 'purchasing', 'admin'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$format = $_GET['format'] ?? 'xls';

if ($_SESSION['role'] === 'karyawan') {
    $stmt = $pdo->prepare("SELECT mr.*, u.nama_lengkap, u.departemen FROM material_requests mr JOIN users u ON mr.user_id = u.id WHERE mr.user_id = ? ORDER BY mr.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
} else {
    $stmt = $pdo->query("SELECT mr.*, u.nama_lengkap, u.departemen FROM material_requests mr JOIN users u ON mr.user_id = u.id ORDER BY mr.created_at DESC");
}
$mrs = $stmt->fetchAll();

if ($format === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="material_request_' . date('Ymd') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['No Request', 'Pemohon', 'Departemen', 'Barang', 'Spesifikasi', 'Jumlah', 'Satuan', 'Tgl Kebutuhan', 'Tujuan', 'Keterangan', 'Status', 'Catatan']);
    foreach ($mrs as $mr) {
        fputcsv($output, [
            $mr['no_request'],
            $mr['nama_lengkap'],
            $mr['departemen'],
            $mr['nama_barang'],
            $mr['spesifikasi'],
            $mr['jumlah'],
            $mr['satuan'],
            $mr['tanggal_kebutuhan'],
            $mr['tujuan_penggunaan'],
            $mr['keterangan'],
            $mr['status'],
            $mr['catatan_penolakan']
        ]);
    }
    fclose($output);
    exit;
}

header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="material_request_' . date('Ymd') . '.xls"');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Material Request</title></head>
<body>
<table border="1" cellpadding="4" cellspacing="0" style="border-collapse:collapse;">
    <tr style="background:#2c3e50;color:#fff;font-weight:bold;">
        <th>No Request</th><th>Pemohon</th><th>Departemen</th><th>Barang</th><th>Spesifikasi</th><th>Jumlah</th><th>Satuan</th><th>Tgl Kebutuhan</th><th>Tujuan</th><th>Keterangan</th><th>Status</th><th>Catatan</th>
    </tr>
    <?php foreach ($mrs as $mr): ?>
    <tr>
        <td><?= $mr['no_request'] ?></td>
        <td><?= $mr['nama_lengkap'] ?></td>
        <td><?= $mr['departemen'] ?></td>
        <td><?= $mr['nama_barang'] ?></td>
        <td><?= $mr['spesifikasi'] ?></td>
        <td><?= $mr['jumlah'] ?></td>
        <td><?= $mr['satuan'] ?></td>
        <td><?= $mr['tanggal_kebutuhan'] ?></td>
        <td><?= $mr['tujuan_penggunaan'] ?></td>
        <td><?= $mr['keterangan'] ?></td>
        <td><?= $mr['status'] ?></td>
        <td><?= $mr['catatan_penolakan'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
