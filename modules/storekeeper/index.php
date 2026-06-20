<?php
$allowed_roles = ['storekeeper'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
$title = 'Proses MR - Gudang';
require_once '../../config/database.php';
require_once '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mr_id = (int)$_POST['mr_id'];
    $action = $_POST['action'] ?? '';

    $stmt = $pdo->prepare("SELECT mr.*, i.stok as stok_tersedia, i.nama_barang as item_nama FROM material_requests mr LEFT JOIN items i ON mr.item_id = i.id WHERE mr.id = ? AND mr.status = 'approved'");
    $stmt->execute([$mr_id]);
    $mr = $stmt->fetch();

    if ($mr) {
        if ($action === 'stok_tersedia') {
            if (!$mr['item_id']) {
                $_SESSION['error'] = "MR ini tidak terkait dengan master barang. Tidak dapat memeriksa stok.";
            } elseif ($mr['jumlah'] > $mr['stok_tersedia']) {
                $_SESSION['error'] = "Stok tidak mencukupi! Permintaan {$mr['jumlah']} {$mr['satuan']}, stok tersedia hanya {$mr['stok_tersedia']} {$mr['satuan']}. Gunakan opsi Stok Kosong.";
            } else {
                $stok_sebelum = $mr['stok_tersedia'];
                $stok_sesudah = $stok_sebelum - $mr['jumlah'];

                $pdo->beginTransaction();
                try {
                    $pdo->prepare("UPDATE items SET stok = ? WHERE id = ?")->execute([$stok_sesudah, $mr['item_id']]);
                    $pdo->prepare("UPDATE material_requests SET status = 'completed' WHERE id = ?")->execute([$mr_id]);

                    $pdo->prepare("INSERT INTO stock_history (item_id, mr_id, tipe, jumlah, stok_sebelum, stok_sesudah, keterangan, created_by) VALUES (?, ?, 'keluar', ?, ?, ?, ?, ?)")
                        ->execute([$mr['item_id'], $mr_id, $mr['jumlah'], $stok_sebelum, $stok_sesudah, "MR: {$mr['no_request']} - {$mr['tujuan_penggunaan']}", $_SESSION['user_id']]);

                    $pdo->commit();
                    $_SESSION['success'] = "MR {$mr['no_request']} selesai. Stok {$mr['item_nama']} berkurang {$mr['jumlah']} {$mr['satuan']}.";
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $_SESSION['error'] = "Gagal memproses: " . $e->getMessage();
                }
            }
        } elseif ($action === 'stok_kosong') {
            $no_pr = generateNoPR($pdo);
            $pdo->prepare("INSERT INTO purchase_requisitions (mr_id, no_pr, storekeeper_id, catatan, status) VALUES (?, ?, ?, ?, 'pending')")
                ->execute([$mr_id, $no_pr, $_SESSION['user_id'], $_POST['catatan'] ?? '']);
            $_SESSION['success'] = "Purchase Requisition dibuat: $no_pr";
        }
    }
    header("Location: index.php");
    exit;
}

$mrs = $pdo->query("SELECT mr.*, u.nama_lengkap, u.departemen FROM material_requests mr JOIN users u ON mr.user_id = u.id WHERE mr.status = 'approved' ORDER BY mr.updated_at ASC")->fetchAll();
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">MR Disetujui - Proses Gudang</h4>
    <a href="history.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-clock-history"></i> Histori Stok</a>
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
                <tr><th>No Request</th><th>Pemohon</th><th>Dept</th><th>Barang</th><th>Spesifikasi</th><th>Jumlah</th><th>Stok</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php if (count($mrs) === 0): ?>
                    <tr><td colspan="8" class="text-center text-muted">Tidak ada MR yang perlu diproses</td></tr>
                <?php endif; ?>
                <?php foreach ($mrs as $mr):
                    $stok_info = $pdo->prepare("SELECT stok, satuan FROM items WHERE id = ?");
                    $stok_info->execute([$mr['item_id']]);
                    $item = $stok_info->fetch();
                    $stok_cukup = $item && $item['stok'] >= $mr['jumlah'];
                ?>
                <tr>
                    <td><strong><?= $mr['no_request'] ?></strong></td>
                    <td><?= $mr['nama_lengkap'] ?></td>
                    <td><?= $mr['departemen'] ?></td>
                    <td><?= $mr['nama_barang'] ?></td>
                    <td><?= $mr['spesifikasi'] ?: '-' ?></td>
                    <td><?= $mr['jumlah'] ?> <?= $mr['satuan'] ?></td>
                    <td>
                        <?php if ($item): ?>
                            <span class="badge bg-<?= $stok_cukup ? 'success' : 'danger' ?>"><?= $item['stok'] ?> <?= $item['satuan'] ?></span>
                        <?php else: ?>
                            <span class="badge bg-secondary">N/A</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                        <?php if ($stok_cukup): ?>
                            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#stokAda<?= $mr['id'] ?>"><i class="bi bi-check-lg"></i> Stok Tersedia</button>
                        <?php else: ?>
                            <button class="btn btn-success btn-sm" disabled><i class="bi bi-check-lg"></i> Stok Tersedia</button>
                        <?php endif; ?>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#stokKosong<?= $mr['id'] ?>"><i class="bi bi-cart-plus"></i> Stok Kosong</button>
                        </div>
                    </td>
                </tr>

                <div class="modal fade" id="stokAda<?= $mr['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header"><h5 class="modal-title">Konfirmasi Stok Tersedia</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <input type="hidden" name="mr_id" value="<?= $mr['id'] ?>">
                                    <input type="hidden" name="action" value="stok_tersedia">
                                    <p>Konfirmasi pengeluaran barang:</p>
                                    <table class="table table-sm">
                                        <tr><td>Barang</td><td><strong><?= $mr['nama_barang'] ?></strong></td></tr>
                                        <tr><td>Jumlah diminta</td><td><strong><?= $mr['jumlah'] ?> <?= $mr['satuan'] ?></strong></td></tr>
                                        <tr><td>Stok tersedia</td><td><strong class="text-success"><?= $item['stok'] ?? 0 ?> <?= $item['satuan'] ?? '' ?></strong></td></tr>
                                        <tr><td>Stok setelah</td><td><strong><?= ($item['stok'] ?? 0) - $mr['jumlah'] ?> <?= $item['satuan'] ?? '' ?></strong></td></tr>
                                    </table>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-success ms-2">Ya, Keluarkan Barang</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="stokKosong<?= $mr['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header"><h5 class="modal-title">Stok Kosong - Buat PR</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <input type="hidden" name="mr_id" value="<?= $mr['id'] ?>">
                                    <input type="hidden" name="action" value="stok_kosong">
                                    <p>Barang <strong><?= $mr['nama_barang'] ?></strong> tidak tersedia / stok tidak cukup. Buat Purchase Requisition?</p>
                                    <div class="mb-3">
                                        <label class="form-label">Catatan untuk Purchasing</label>
                                        <textarea name="catatan" class="form-control" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-warning ms-2">Buat PR</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
