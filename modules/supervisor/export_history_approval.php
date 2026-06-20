<?php
$allowed_roles = ['supervisor'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$format = $_GET['format'] ?? 'xls';
$search = trim($_GET['search'] ?? '');

$sql = "SELECT mr.*, u.nama_lengkap, u.departemen FROM material_requests mr JOIN users u ON mr.user_id = u.id WHERE mr.supervisor_id = ? AND mr.status IN ('pending_manager','approved','rejected','completed')";
$params = [$_SESSION['user_id']];

if ($search !== '') {
    $sql .= " AND (mr.no_request LIKE ? OR mr.nama_barang LIKE ? OR u.nama_lengkap LIKE ? OR mr.tujuan_penggunaan LIKE ? OR mr.status LIKE ?)";
    $like = "%$search%";
    $params = array_merge($params, [$like, $like, $like, $like, $like]);
}

$sql .= " ORDER BY mr.supervisor_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$histories = $stmt->fetchAll();

$label = ['pending_manager'=>'Menunggu Manager','approved'=>'Disetujui','rejected'=>'Ditolak','completed'=>'Selesai'];

if ($format === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="histori_approval_' . date('Ymd') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['No Request', 'Pemohon', 'Departemen', 'Barang', 'Spesifikasi', 'Jumlah', 'Satuan', 'Tgl Kebutuhan', 'Tujuan', 'Keterangan', 'Status', 'Catatan Supervisor', 'Alasan Penolakan', 'Tgl Approval']);
    foreach ($histories as $mr) {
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
            $label[$mr['status']] ?? $mr['status'],
            $mr['supervisor_note'],
            $mr['catatan_penolakan'],
            $mr['supervisor_at']
        ]);
    }
    fclose($output);
    exit;
}

header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="histori_approval_' . date('Ymd') . '.xls"');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Histori Approval</title></head>
<body>
<table border="1" cellpadding="4" cellspacing="0" style="border-collapse:collapse;">
    <tr style="background:#2c3e50;color:#fff;font-weight:bold;">
        <th>No Request</th><th>Pemohon</th><th>Departemen</th><th>Barang</th><th>Spesifikasi</th><th>Jumlah</th><th>Satuan</th><th>Tgl Kebutuhan</th><th>Tujuan</th><th>Keterangan</th><th>Status</th><th>Catatan Supervisor</th><th>Alasan Penolakan</th><th>Tgl Approval</th>
    </tr>
    <?php foreach ($histories as $mr): ?>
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
        <td><?= $label[$mr['status']] ?? $mr['status'] ?></td>
        <td><?= $mr['supervisor_note'] ?></td>
        <td><?= $mr['catatan_penolakan'] ?></td>
        <td><?= $mr['supervisor_at'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
