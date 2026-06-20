<?php
$allowed_roles = ['purchasing'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
$title = 'Purchase Order';
require_once '../../config/database.php';
require_once '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pr_id = (int)$_POST['pr_id'];
    $vendor = $_POST['vendor'] ?? '';
    $harga = $_POST['harga'] ?? 0;

    $stmt = $pdo->prepare("SELECT * FROM purchase_requisitions WHERE id = ? AND status = 'pending'");
    $stmt->execute([$pr_id]);
    $pr = $stmt->fetch();

    if ($pr && !empty($vendor)) {
        $no_po = generateNoPO($pdo);
        $pdo->prepare("INSERT INTO purchase_orders (pr_id, no_po, vendor, harga, status, purchasing_id) VALUES (?, ?, ?, ?, 'dikirim', ?)")
            ->execute([$pr_id, $no_po, $vendor, $harga, $_SESSION['user_id']]);
        $pdo->prepare("UPDATE purchase_requisitions SET status = 'dipesan' WHERE id = ?")->execute([$pr_id]);
        $_SESSION['success'] = "Purchase Order berhasil dibuat: $no_po";
    }
    header("Location: index.php");
    exit;
}

if (isset($_GET['terima'])) {
    $po_id = (int)$_GET['terima'];
    $stmt = $pdo->prepare("SELECT * FROM purchase_orders WHERE id = ?");
    $stmt->execute([$po_id]);
    $po = $stmt->fetch();

    if ($po) {
        $pdo->prepare("UPDATE purchase_orders SET status = 'diterima' WHERE id = ?")->execute([$po_id]);
        $pdo->prepare("UPDATE purchase_requisitions SET status = 'diterima' WHERE id = ?")->execute([$po['pr_id']]);
        $_SESSION['success'] = "Barang dari PO {$po['no_po']} telah diterima.";
    }
    header("Location: index.php");
    exit;
}

$prs = $pdo->query("SELECT pr.*, mr.nama_barang, mr.spesifikasi, mr.jumlah, mr.satuan, mr.no_request FROM purchase_requisitions pr JOIN material_requests mr ON pr.mr_id = mr.id WHERE pr.status = 'pending' ORDER BY pr.created_at ASC")->fetchAll();

$pos = $pdo->query("SELECT po.*, pr.no_pr, mr.nama_barang, mr.jumlah, mr.satuan FROM purchase_orders po JOIN purchase_requisitions pr ON po.pr_id = pr.id JOIN material_requests mr ON pr.mr_id = mr.id ORDER BY po.created_at DESC")->fetchAll();
?>
<?php require_once '../../includes/sidebar.php'; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<div class="row purchasing-row">
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm">
            <div class="card-header"><h6 class="mb-0">PR Menunggu PO</h6></div>
            <div class="card-body">
                <?php if (count($prs) === 0): ?>
                    <p class="text-muted text-center mb-0">Semua PR sudah diproses</p>
                <?php endif; ?>
                <?php foreach ($prs as $pr): ?>
                    <div class="border rounded p-3 mb-2">
                        <form method="POST">
                            <input type="hidden" name="pr_id" value="<?= $pr['id'] ?>">
                            <div class="mb-1"><strong><?= $pr['no_pr'] ?></strong> (MR: <?= $pr['no_request'] ?>)</div>
                            <div class="mb-2"><?= $pr['nama_barang'] ?> - <?= $pr['jumlah'] ?> <?= $pr['satuan'] ?></div>
                            <?php if ($pr['spesifikasi']): ?>
                                <div class="small text-muted mb-2">Spesifikasi: <?= htmlspecialchars($pr['spesifikasi']) ?></div>
                            <?php endif; ?>
                            <div class="mb-2">
                                <input type="text" name="vendor" class="form-control form-control-sm" placeholder="Nama Vendor" required>
                            </div>
                            <div class="mb-2">
                                <input type="number" name="harga" class="form-control form-control-sm" placeholder="Harga" step="0.01" min="0">
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm w-100">Terbitkan PO</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-md-7 mb-4">
        <div class="card shadow-sm">
            <div class="card-header"><h6 class="mb-0">Daftar Purchase Order</h6></div>
            <div class="card-body">
                <div class="table-wrap"><table class="table table-hover">
                    <thead>
                        <tr><th>No PO</th><th>No PR</th><th>Barang</th><th>Vendor</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php if (count($pos) === 0): ?>
                            <tr><td colspan="7" class="text-center text-muted">Belum ada PO</td></tr>
                        <?php endif; ?>
                        <?php foreach ($pos as $po): ?>
                        <tr>
                            <td><strong><?= $po['no_po'] ?></strong></td>
                            <td><?= $po['no_pr'] ?></td>
                            <td><?= $po['nama_barang'] ?> (<?= $po['jumlah'] ?> <?= $po['satuan'] ?>)</td>
                            <td><?= htmlspecialchars($po['vendor']) ?></td>
                            <td><?= $po['harga'] ? 'Rp ' . number_format($po['harga'], 0, ',', '.') : '-' ?></td>
                            <td><span class="badge bg-<?= $po['status'] === 'diterima' ? 'success' : 'info' ?>"><?= $po['status'] ?></span></td>
                            <td>
                                <?php if ($po['status'] === 'dikirim'): ?>
                                    <a href="?terima=<?= $po['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Terima barang ini?')"><i class="bi bi-check-lg"></i> Terima</a>
                                <?php else: ?>
                                    <span class="text-success"><i class="bi bi-check-circle"></i> Diterima</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                </table></div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
