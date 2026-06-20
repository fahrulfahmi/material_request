<?php
$allowed_roles = ['storekeeper', 'admin'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
$title = 'Histori Stok';
require_once '../../config/database.php';
require_once '../../includes/header.php';

$histories = $pdo->query("SELECT sh.*, i.kode_barang, i.nama_barang, i.satuan, u.nama_lengkap, mr.no_request FROM stock_history sh LEFT JOIN items i ON sh.item_id = i.id LEFT JOIN users u ON sh.created_by = u.id LEFT JOIN material_requests mr ON sh.mr_id = mr.id ORDER BY sh.created_at DESC LIMIT 100")->fetchAll();
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Histori Pergerakan Stok</h4>
    <div class="d-flex gap-2">
        <div class="dropdown">
            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-download"></i> Export</button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="export_history.php?format=xls"><i class="bi bi-file-earmark-excel"></i> Export XLS</a></li>
                <li><a class="dropdown-item" href="export_history.php?format=csv"><i class="bi bi-file-earmark-text"></i> Export CSV</a></li>
            </ul>
        </div>
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-wrap"><table class="table table-hover">
            <thead>
                <tr><th>Waktu</th><th>Kode Barang</th><th>Nama Barang</th><th>Tipe</th><th>Jumlah</th><th>Stok Sebelum</th><th>Stok Sesudah</th><th>No MR</th><th>Keterangan</th><th>Oleh</th></tr>
            </thead>
            <tbody>
                <?php if (count($histories) === 0): ?>
                    <tr><td colspan="10" class="text-center text-muted">Belum ada histori stok</td></tr>
                <?php endif; ?>
                <?php foreach ($histories as $h): ?>
                <tr>
                    <td><?= date('d/m/Y H:i', strtotime($h['created_at'])) ?></td>
                    <td><?= htmlspecialchars($h['kode_barang'] ?: '-') ?></td>
                    <td><?= htmlspecialchars($h['nama_barang']) ?></td>
                    <td>
                        <?php
                        $map = ['keluar'=>'danger', 'masuk'=>'success', 'penyesuaian'=>'warning'];
                        $badge = $map[$h['tipe']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $badge ?>"><?= $h['tipe'] ?></span>
                    </td>
                    <td><?= $h['jumlah'] ?> <?= $h['satuan'] ?></td>
                    <td><?= $h['stok_sebelum'] ?></td>
                    <td><?= $h['stok_sesudah'] ?></td>
                    <td><?= $h['no_request'] ?: '-' ?></td>
                    <td><?= htmlspecialchars($h['keterangan'] ?: '-') ?></td>
                    <td><?= htmlspecialchars($h['nama_lengkap'] ?: '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
