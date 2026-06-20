<?php
$allowed_roles = ['purchasing'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
$title = 'Daftar Purchase Requisition';
require_once '../../config/database.php';
require_once '../../includes/header.php';

$prs = $pdo->query("SELECT pr.*, mr.nama_barang, mr.jumlah, mr.satuan, mr.no_request FROM purchase_requisitions pr JOIN material_requests mr ON pr.mr_id = mr.id ORDER BY pr.created_at DESC")->fetchAll();
?>
<?php require_once '../../includes/sidebar.php'; ?>

<h4 class="mb-3">Daftar Purchase Requisition</h4>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-wrap"><table class="table table-hover">
            <thead>
                <tr><th>No PR</th><th>No MR</th><th>Barang</th><th>Jumlah</th><th>Catatan</th><th>Status</th><th>Dibuat</th><th>PO</th></tr>
            </thead>
            <tbody>
                <?php if (count($prs) === 0): ?>
                    <tr><td colspan="8" class="text-center text-muted">Belum ada PR</td></tr>
                <?php endif; ?>
                <?php foreach ($prs as $pr): ?>
                <tr>
                    <td><strong><?= $pr['no_pr'] ?></strong></td>
                    <td><?= $pr['no_request'] ?></td>
                    <td><?= $pr['nama_barang'] ?></td>
                    <td><?= $pr['jumlah'] ?> <?= $pr['satuan'] ?></td>
                    <td><?= htmlspecialchars($pr['catatan'] ?: '-') ?></td>
                    <td>
                        <?php
                        $map = ['pending'=>'warning', 'dipesan'=>'info', 'diterima'=>'success'];
                        $badge = $map[$pr['status']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $badge ?>"><?= $pr['status'] ?></span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($pr['created_at'])) ?></td>
                    <td>
                        <?php if ($pr['status'] === 'pending'): ?>
                            <a href="index.php?pr_id=<?= $pr['id'] ?>" class="btn btn-sm btn-primary">Buat PO</a>
                        <?php else: ?>
                            <?php
                            $stmt = $pdo->prepare("SELECT no_po FROM purchase_orders WHERE pr_id = ?");
                            $stmt->execute([$pr['id']]);
                            $po = $stmt->fetch();
                            echo $po ? '<span class="badge bg-info">' . $po['no_po'] . '</span>' : '-';
                            ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
