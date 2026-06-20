<?php
$allowed_roles = ['manager'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
$title = 'Histori Approval';
require_once '../../config/database.php';
require_once '../../includes/header.php';

$search = trim($_GET['search'] ?? '');

$sql = "SELECT mr.*, u.nama_lengkap, u.departemen, s.nama_lengkap as supervisor_nama FROM material_requests mr JOIN users u ON mr.user_id = u.id LEFT JOIN users s ON mr.supervisor_id = s.id WHERE mr.manager_id = ? AND mr.status IN ('approved','rejected','completed')";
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
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0">Histori Approval Saya</h4>
    <div class="d-flex gap-2">
        <div class="dropdown">
            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-download"></i> Export</button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="export_history_approval.php?format=xls&search=<?= urlencode($search) ?>"><i class="bi bi-file-earmark-excel"></i> Export XLS</a></li>
                <li><a class="dropdown-item" href="export_history_approval.php?format=csv&search=<?= urlencode($search) ?>"><i class="bi bi-file-earmark-text"></i> Export CSV</a></li>
            </ul>
        </div>
        <span class="text-muted small align-self-center"><?= count($histories) ?> total</span>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-8 col-lg-6">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari no request, barang, pemohon, tujuan, status..." value="<?= htmlspecialchars($search) ?>">
                    <?php if ($search !== ''): ?>
                    <a href="history.php" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                    <?php endif; ?>
                    <button class="btn btn-primary" type="submit">Cari</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if (count($histories) === 0): ?>
<div class="card shadow-sm">
    <div class="card-body text-center py-5">
        <i class="bi bi-clock-history text-muted" style="font-size:3rem;"></i>
        <p class="text-muted mt-3 mb-0">
            <?= $search ? 'Pencarian "' . htmlspecialchars($search) . '" tidak ditemukan.' : 'Belum ada histori approval.' ?>
        </p>
    </div>
</div>
<?php endif; ?>

<?php foreach ($histories as $mr): ?>
<div class="card shadow-sm mb-3 border-0">
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-12 d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="mb-1 fw-bold"><?= $mr['no_request'] ?></h5>
                    <div class="d-flex align-items-center gap-2 text-muted small">
                        <i class="bi bi-calendar3"></i> Dibuat <?= date('d M Y H:i', strtotime($mr['created_at'])) ?>
                        <i class="bi bi-person ms-2"></i> <?= $mr['departemen'] ?>
                    </div>
                </div>
                <div class="text-end">
                    <?php
                    $map = ['approved'=>'bg-success','rejected'=>'bg-danger','completed'=>'bg-info'];
                    $label = ['approved'=>'Disetujui','rejected'=>'Ditolak','completed'=>'Selesai'];
                    ?>
                    <span class="badge <?= $map[$mr['status']] ?? 'bg-secondary' ?> fs-6 px-3 py-2 d-block mb-1">
                        <?= $label[$mr['status']] ?? $mr['status'] ?>
                    </span>
                    <small class="text-muted"><?= $mr['manager_at'] ? date('d M Y H:i', strtotime($mr['manager_at'])) : '-' ?></small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 p-3 rounded" style="background:#f8f9fb;">
                    <i class="bi bi-person-circle fs-4 text-primary"></i>
                    <div>
                        <div class="small text-muted">Pemohon</div>
                        <strong><?= $mr['nama_lengkap'] ?></strong>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 p-3 rounded" style="background:#f8f9fb;">
                    <i class="bi bi-box-seam fs-4 text-success"></i>
                    <div>
                        <div class="small text-muted">Barang</div>
                        <strong><?= $mr['nama_barang'] ?></strong>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 p-3 rounded" style="background:#f8f9fb;">
                    <i class="bi bi-sort-numeric-up fs-4 text-warning"></i>
                    <div>
                        <div class="small text-muted">Jumlah</div>
                        <strong><?= $mr['jumlah'] ?> <?= $mr['satuan'] ?></strong>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="row g-2">
                    <?php if ($mr['tanggal_kebutuhan']): ?>
                    <div class="col-md-3">
                        <div class="small text-muted">Kebutuhan</div>
                        <span class="fw-medium"><?= date('d/m/Y', strtotime($mr['tanggal_kebutuhan'])) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="col-md-5">
                        <div class="small text-muted">Tujuan</div>
                        <span class="fw-medium"><?= htmlspecialchars($mr['tujuan_penggunaan']) ?></span>
                    </div>
                </div>
            </div>

            <?php if ($mr['supervisor_nama']): ?>
            <div class="col-12">
                <div class="p-3 rounded" style="background:#f0fdf4;border-left:3px solid #22c55e;">
                    <div class="small text-muted mb-1"><i class="bi bi-check-circle text-success"></i> Direview oleh Supervisor: <?= $mr['supervisor_nama'] ?></div>
                    <span><?= htmlspecialchars($mr['supervisor_note'] ?: 'Tidak ada catatan') ?></span>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($mr['manager_note']): ?>
            <div class="col-12">
                <div class="p-3 rounded" style="background:#eff6ff;border-left:3px solid #3b82f6;">
                    <div class="small text-muted mb-1"><i class="bi bi-chat-square-text"></i> Catatan Manager</div>
                    <span><?= htmlspecialchars($mr['manager_note']) ?></span>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($mr['catatan_penolakan']): ?>
            <div class="col-12">
                <div class="p-3 rounded" style="background:#fef2f2;border-left:3px solid #ef4444;">
                    <div class="small text-muted mb-1"><i class="bi bi-exclamation-triangle"></i> Alasan Penolakan</div>
                    <span><?= htmlspecialchars($mr['catatan_penolakan']) ?></span>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php require_once '../../includes/footer.php'; ?>
