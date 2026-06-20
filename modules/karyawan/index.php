<?php
$allowed_roles = ['karyawan'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
$title = 'Daftar MR Saya';
require_once '../../config/database.php';
require_once '../../includes/header.php';

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM material_requests WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$mrs = $stmt->fetchAll();
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Material Request Saya</h4>
    <div class="d-flex gap-2">
        <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Buat MR Baru</a>
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-download"></i> Export</button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="export_mr.php?format=xls"><i class="bi bi-file-earmark-excel"></i> Export XLS</a></li>
                <li><a class="dropdown-item" href="export_mr.php?format=csv"><i class="bi bi-file-earmark-text"></i> Export CSV</a></li>
            </ul>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-wrap"><table class="table table-hover">
            <thead>
                <tr>
                    <th>No Request</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Tgl Kebutuhan</th>
                    <th>Tujuan</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($mrs) === 0): ?>
                    <tr><td colspan="7" class="text-center text-muted">Belum ada MR</td></tr>
                <?php endif; ?>
                <?php foreach ($mrs as $mr): ?>
                <tr>
                    <td><strong><?= $mr['no_request'] ?></strong></td>
                    <td><?= $mr['nama_barang'] ?></td>
                    <td><?= $mr['jumlah'] ?> <?= $mr['satuan'] ?></td>
                    <td><?= $mr['tanggal_kebutuhan'] ? date('d/m/Y', strtotime($mr['tanggal_kebutuhan'])) : '-' ?></td>
                    <td><?= htmlspecialchars($mr['tujuan_penggunaan']) ?></td>
                    <td>
                        <?php
                        $map = ['draft'=>'secondary','pending_supervisor'=>'warning','pending_manager'=>'info','approved'=>'success','rejected'=>'danger','completed'=>'primary'];
                        $badge = $map[$mr['status']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $badge ?>"><?= $mr['status'] ?></span>
                        <?php if ($mr['status'] === 'rejected' && $mr['catatan_penolakan']): ?>
                            <i class="bi bi-info-circle text-danger" data-bs-toggle="tooltip" title="<?= htmlspecialchars($mr['catatan_penolakan']) ?>"></i>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($mr['keterangan'] ?: '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
