<?php
require_once 'config/app.php';
require_once 'includes/auth_check.php';
$role = $_SESSION['role'];
$title = 'Dashboard';
require_once 'config/database.php';
require_once 'includes/header.php';

$user_id = $_SESSION['user_id'];

if ($role === 'admin') {
    $total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $total_mr = $pdo->query("SELECT COUNT(*) FROM material_requests")->fetchColumn();
    $total_pr = $pdo->query("SELECT COUNT(*) FROM purchase_requisitions")->fetchColumn();
    $total_po = $pdo->query("SELECT COUNT(*) FROM purchase_orders")->fetchColumn();
} elseif ($role === 'karyawan') {
    $total_mr = $pdo->prepare("SELECT COUNT(*) FROM material_requests WHERE user_id = ?");
    $total_mr->execute([$user_id]); $total_mr = $total_mr->fetchColumn();
    $pending = $pdo->prepare("SELECT COUNT(*) FROM material_requests WHERE user_id = ? AND status IN ('pending_supervisor','pending_manager')");
    $pending->execute([$user_id]); $pending = $pending->fetchColumn();
    $approved = $pdo->prepare("SELECT COUNT(*) FROM material_requests WHERE user_id = ? AND status = 'approved'");
    $approved->execute([$user_id]); $approved = $approved->fetchColumn();
    $rejected = $pdo->prepare("SELECT COUNT(*) FROM material_requests WHERE user_id = ? AND status = 'rejected'");
    $rejected->execute([$user_id]); $rejected = $rejected->fetchColumn();
} elseif ($role === 'supervisor') {
    $pending = $pdo->query("SELECT COUNT(*) FROM material_requests WHERE status = 'pending_supervisor'")->fetchColumn();
    $total = $pdo->query("SELECT COUNT(*) FROM material_requests WHERE status IN ('pending_supervisor','pending_manager','approved','rejected')")->fetchColumn();
} elseif ($role === 'manager') {
    $pending = $pdo->query("SELECT COUNT(*) FROM material_requests WHERE status = 'pending_manager'")->fetchColumn();
    $total = $pdo->query("SELECT COUNT(*) FROM material_requests WHERE status IN ('approved','rejected','pending_manager')")->fetchColumn();
} elseif ($role === 'storekeeper') {
    $approved = $pdo->query("SELECT COUNT(*) FROM material_requests WHERE status = 'approved'")->fetchColumn();
    $total_pr = $pdo->query("SELECT COUNT(*) FROM purchase_requisitions")->fetchColumn();
    $pending_pr = $pdo->query("SELECT COUNT(*) FROM purchase_requisitions WHERE status = 'pending'")->fetchColumn();
} elseif ($role === 'purchasing') {
    $total_pr = $pdo->query("SELECT COUNT(*) FROM purchase_requisitions WHERE status = 'pending'")->fetchColumn();
    $total_po = $pdo->query("SELECT COUNT(*) FROM purchase_orders")->fetchColumn();
    $pending_po = $pdo->query("SELECT COUNT(*) FROM purchase_orders WHERE status = 'dikirim'")->fetchColumn();
}
?>
<?php require_once 'includes/sidebar.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Dashboard</h4>
    <span class="text-muted"><?= date('d F Y') ?></span>
</div>

<div class="row g-3 mb-4 dash-row">
    <?php if ($role === 'admin'): ?>
        <div class="col-md-3"><div class="card stat-card shadow-sm p-3 text-center"><h5><?= $total_users ?></h5><small class="text-muted">Total User</small></div></div>
        <div class="col-md-3"><div class="card stat-card shadow-sm p-3 text-center"><h5><?= $total_mr ?></h5><small class="text-muted">Total MR</small></div></div>
        <div class="col-md-3"><div class="card stat-card shadow-sm p-3 text-center"><h5><?= $total_pr ?></h5><small class="text-muted">Total PR</small></div></div>
        <div class="col-md-3"><div class="card stat-card shadow-sm p-3 text-center"><h5><?= $total_po ?></h5><small class="text-muted">Total PO</small></div></div>
    <?php elseif ($role === 'karyawan'): ?>
        <div class="col-md-3"><div class="card stat-card shadow-sm p-3 text-center border-primary"><h5 class="text-primary"><?= $total_mr ?></h5><small class="text-muted">Total MR Saya</small></div></div>
        <div class="col-md-3"><div class="card stat-card shadow-sm p-3 text-center border-warning"><h5 class="text-warning"><?= $pending ?></h5><small class="text-muted">Menunggu Persetujuan</small></div></div>
        <div class="col-md-3"><div class="card stat-card shadow-sm p-3 text-center border-success"><h5 class="text-success"><?= $approved ?></h5><small class="text-muted">Disetujui</small></div></div>
        <div class="col-md-3"><div class="card stat-card shadow-sm p-3 text-center border-danger"><h5 class="text-danger"><?= $rejected ?></h5><small class="text-muted">Ditolak</small></div></div>
    <?php elseif ($role === 'supervisor'): ?>
        <div class="col-md-6"><div class="card stat-card shadow-sm p-3 text-center border-warning"><h5 class="text-warning"><?= $pending ?></h5><small class="text-muted">MR Menunggu Review</small></div></div>
        <div class="col-md-6"><div class="card stat-card shadow-sm p-3 text-center"><h5><?= $total ?></h5><small class="text-muted">Total MR Diproses</small></div></div>
    <?php elseif ($role === 'manager'): ?>
        <div class="col-md-6"><div class="card stat-card shadow-sm p-3 text-center border-warning"><h5 class="text-warning"><?= $pending ?></h5><small class="text-muted">MR Menunggu Approval</small></div></div>
        <div class="col-md-6"><div class="card stat-card shadow-sm p-3 text-center"><h5><?= $total ?></h5><small class="text-muted">Total MR</small></div></div>
    <?php elseif ($role === 'storekeeper'): ?>
        <div class="col-md-4"><div class="card stat-card shadow-sm p-3 text-center border-success"><h5 class="text-success"><?= $approved ?></h5><small class="text-muted">MR Disetujui</small></div></div>
        <div class="col-md-4"><div class="card stat-card shadow-sm p-3 text-center"><h5><?= $total_pr ?></h5><small class="text-muted">Total PR</small></div></div>
        <div class="col-md-4"><div class="card stat-card shadow-sm p-3 text-center border-warning"><h5 class="text-warning"><?= $pending_pr ?></h5><small class="text-muted">PR Pending</small></div></div>
    <?php elseif ($role === 'purchasing'): ?>
        <div class="col-md-4"><div class="card stat-card shadow-sm p-3 text-center border-warning"><h5 class="text-warning"><?= $total_pr ?></h5><small class="text-muted">PR Menunggu PO</small></div></div>
        <div class="col-md-4"><div class="card stat-card shadow-sm p-3 text-center border-info"><h5 class="text-info"><?= $total_po ?></h5><small class="text-muted">Total PO</small></div></div>
        <div class="col-md-4"><div class="card stat-card shadow-sm p-3 text-center border-secondary"><h5 class="text-secondary"><?= $pending_po ?></h5><small class="text-muted">PO Dikirim</small></div></div>
    <?php endif; ?>
</div>

<?php if ($role === 'admin'): ?>
<div class="card shadow-sm">
    <div class="card-header"><h6 class="mb-0">Semua Material Request</h6></div>
    <div class="card-body">
        <div class="table-wrap"><table class="table table-hover">
            <thead><tr><th>No Request</th><th>Pemohon</th><th>Barang</th><th>Jumlah</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
                <?php $mrs = $pdo->query("SELECT mr.*, u.nama_lengkap FROM material_requests mr JOIN users u ON mr.user_id = u.id ORDER BY mr.created_at DESC LIMIT 10")->fetchAll(); ?>
                <?php foreach ($mrs as $mr): ?>
                <tr>
                    <td><?= $mr['no_request'] ?></td>
                    <td><?= $mr['nama_lengkap'] ?></td>
                    <td><?= $mr['nama_barang'] ?></td>
                    <td><?= $mr['jumlah'] ?> <?= $mr['satuan'] ?></td>
                    <td><span class="badge bg-<?= $mr['status'] === 'approved' ? 'success' : ($mr['status'] === 'rejected' ? 'danger' : ($mr['status'] === 'completed' ? 'info' : 'warning')) ?>"><?= $mr['status'] ?></span></td>
                    <td><?= date('d/m/Y', strtotime($mr['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php endif; ?>

<?php
if ($role === 'karyawan') {
    $stmt = $pdo->prepare("SELECT * FROM material_requests WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
    $stmt->execute([$user_id]);
    $mrs = $stmt->fetchAll();
    if (count($mrs) > 0): ?>
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center"><h6 class="mb-0">MR Terbaru Saya</h6><a href="<?= BASE_URL ?>/modules/karyawan/export_mr.php?format=xls" class="btn btn-outline-secondary btn-sm"><i class="bi bi-download"></i></a></div>
        <div class="card-body">
            <div class="table-wrap"><table class="table table-hover">
                <thead><tr><th>No Request</th><th>Barang</th><th>Jumlah</th><th>Status</th><th>Tanggal</th></tr></thead>
                <tbody>
                    <?php foreach ($mrs as $mr): ?>
                    <tr>
                        <td><?= $mr['no_request'] ?></td>
                        <td><?= $mr['nama_barang'] ?></td>
                        <td><?= $mr['jumlah'] ?> <?= $mr['satuan'] ?></td>
                        <td><span class="badge bg-<?= $mr['status'] === 'approved' ? 'success' : ($mr['status'] === 'rejected' ? 'danger' : ($mr['status'] === 'completed' ? 'info' : 'warning')) ?>"><?= $mr['status'] ?></span></td>
                        <td><?= date('d/m/Y', strtotime($mr['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
    <?php endif;
} elseif ($role === 'supervisor') {
    $mrs = $pdo->query("SELECT mr.*, u.nama_lengkap, u.departemen FROM material_requests mr JOIN users u ON mr.user_id = u.id WHERE mr.status = 'pending_supervisor' ORDER BY mr.created_at ASC LIMIT 10")->fetchAll();
    if (count($mrs) > 0): ?>
    <div class="card shadow-sm">
        <div class="card-header"><h6 class="mb-0">MR Perlu Review</h6></div>
        <div class="card-body">
            <div class="table-wrap"><table class="table table-hover">
                <thead><tr><th>No Request</th><th>Pemohon</th><th>Barang</th><th>Jumlah</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($mrs as $mr): ?>
                    <tr>
                        <td><?= $mr['no_request'] ?></td>
                        <td><?= $mr['nama_lengkap'] ?> (<?= $mr['departemen'] ?>)</td>
                        <td><?= $mr['nama_barang'] ?></td>
                        <td><?= $mr['jumlah'] ?> <?= $mr['satuan'] ?></td>
                        <td><a href="<?= BASE_URL ?>/modules/supervisor/index.php" class="btn btn-sm btn-primary">Review</a></td>
                    </tr>
                    <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
    <?php endif;
} elseif ($role === 'manager') {
    $mrs = $pdo->query("SELECT mr.*, u.nama_lengkap, u.departemen FROM material_requests mr JOIN users u ON mr.user_id = u.id WHERE mr.status = 'pending_manager' ORDER BY mr.created_at ASC LIMIT 10")->fetchAll();
    if (count($mrs) > 0): ?>
    <div class="card shadow-sm">
        <div class="card-header"><h6 class="mb-0">MR Perlu Approval</h6></div>
        <div class="card-body">
            <div class="table-wrap"><table class="table table-hover">
                <thead><tr><th>No Request</th><th>Pemohon</th><th>Barang</th><th>Jumlah</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($mrs as $mr): ?>
                    <tr>
                        <td><?= $mr['no_request'] ?></td>
                        <td><?= $mr['nama_lengkap'] ?> (<?= $mr['departemen'] ?>)</td>
                        <td><?= $mr['nama_barang'] ?></td>
                        <td><?= $mr['jumlah'] ?> <?= $mr['satuan'] ?></td>
                        <td><a href="<?= BASE_URL ?>/modules/manager/index.php" class="btn btn-sm btn-primary">Approval</a></td>
                    </tr>
                    <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
    <?php endif;
} elseif ($role === 'storekeeper') {
    $mrs = $pdo->query("SELECT mr.*, u.nama_lengkap FROM material_requests mr JOIN users u ON mr.user_id = u.id WHERE mr.status = 'approved' ORDER BY mr.updated_at ASC LIMIT 10")->fetchAll();
    if (count($mrs) > 0): ?>
    <div class="card shadow-sm">
        <div class="card-header"><h6 class="mb-0">MR Siap Diproses</h6></div>
        <div class="card-body">
            <div class="table-wrap"><table class="table table-hover">
                <thead><tr><th>No Request</th><th>Pemohon</th><th>Barang</th><th>Jumlah</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($mrs as $mr): ?>
                    <tr>
                        <td><?= $mr['no_request'] ?></td>
                        <td><?= $mr['nama_lengkap'] ?></td>
                        <td><?= $mr['nama_barang'] ?></td>
                        <td><?= $mr['jumlah'] ?> <?= $mr['satuan'] ?></td>
                        <td><a href="<?= BASE_URL ?>/modules/storekeeper/index.php" class="btn btn-sm btn-primary">Proses</a></td>
                    </tr>
                    <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
    <?php endif;
} elseif ($role === 'purchasing') {
    $prs = $pdo->query("SELECT pr.*, mr.nama_barang, mr.jumlah, mr.satuan FROM purchase_requisitions pr JOIN material_requests mr ON pr.mr_id = mr.id WHERE pr.status = 'pending' ORDER BY pr.created_at ASC LIMIT 10")->fetchAll();
    if (count($prs) > 0): ?>
    <div class="card shadow-sm">
        <div class="card-header"><h6 class="mb-0">PR Perlu PO</h6></div>
        <div class="card-body">
            <div class="table-wrap"><table class="table table-hover">
                <thead><tr><th>No PR</th><th>Barang</th><th>Jumlah</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($prs as $pr): ?>
                    <tr>
                        <td><?= $pr['no_pr'] ?></td>
                        <td><?= $pr['nama_barang'] ?></td>
                        <td><?= $pr['jumlah'] ?> <?= $pr['satuan'] ?></td>
                        <td><a href="<?= BASE_URL ?>/modules/purchasing/index.php" class="btn btn-sm btn-primary">Buat PO</a></td>
                    </tr>
                    <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
    <?php endif;
} ?>

<?php require_once 'includes/footer.php'; ?>
