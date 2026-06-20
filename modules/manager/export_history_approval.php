<?php
$allowed_roles = ['manager'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

$format = $_GET['format'] ?? 'xls';
$search = trim($_GET['search'] ?? '');

$sql = "SELECT mr.*, u.nama_lengkap, u.departemen FROM material_requests mr JOIN users u ON mr.user_id = u.id WHERE mr.manager_id = ? AND mr.status IN ('approved','rejected','completed')";
$params = [$_SESSION['user_id']];

if ($search !== '') {
    $sql .= " AND (mr.no_request LIKE ? OR mr.nama_barang LIKE ? OR u.nama_lengkap LIKE ? OR mr.tujuan_penggunaan LIKE ? OR mr.status LIKE ?)";
    $like = "%$search%";
    $params = array_merge($params, [$like, $like, $like, $like, $like]);
}

$sql .= " ORDER BY mr.manager_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$histories = $stmt->fetchAll();

$statusLabel = ['approved'=>'Disetujui','rejected'=>'Ditolak','completed'=>'Selesai'];

if ($format === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="histori_approval_manager.csv"');
    $f = fopen('php://output', 'w');
    fwrite($f, "\xEF\xBB\xBF");
    fputcsv($f, ['No Request','Pemohon','Departemen','Barang','Spesifikasi','Jumlah','Satuan','Tujuan','Supervisor Note','Status','Tgl Approval']);
    foreach ($histories as $r) {
        fputcsv($f, [
            $r['no_request'], $r['nama_lengkap'], $r['departemen'], $r['nama_barang'],
            $r['spesifikasi'], $r['jumlah'], $r['satuan'], $r['tujuan_penggunaan'],
            $r['supervisor_note'], $statusLabel[$r['status']] ?? $r['status'],
            $r['manager_at'] ? date('d/m/Y H:i', strtotime($r['manager_at'])) : ''
        ]);
    }
    fclose($f);
    exit;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="histori_approval_manager.xls"');
?>
<html>
<head><meta charset="UTF-8"><title>Histori Approval Manager</title></head>
<body>
<table border="1">
<thead>
<tr><th>No Request</th><th>Pemohon</th><th>Departemen</th><th>Barang</th><th>Spesifikasi</th><th>Jumlah</th><th>Satuan</th><th>Tujuan</th><th>Supervisor Note</th><th>Status</th><th>Tgl Approval</th></tr>
</thead>
<tbody>
<?php foreach ($histories as $r): ?>
<tr>
<td><?= $r['no_request'] ?></td>
<td><?= $r['nama_lengkap'] ?></td>
<td><?= $r['departemen'] ?></td>
<td><?= $r['nama_barang'] ?></td>
<td><?= $r['spesifikasi'] ?></td>
<td><?= $r['jumlah'] ?></td>
<td><?= $r['satuan'] ?></td>
<td><?= $r['tujuan_penggunaan'] ?></td>
<td><?= $r['supervisor_note'] ?></td>
<td><?= $statusLabel[$r['status']] ?? $r['status'] ?></td>
<td><?= $r['manager_at'] ? date('d/m/Y H:i', strtotime($r['manager_at'])) : '' ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</body>
</html>
