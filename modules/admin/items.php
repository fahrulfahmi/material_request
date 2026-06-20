<?php
$allowed_roles = ['admin'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
$title = 'Kelola Barang';
require_once '../../config/database.php';
require_once '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $spesifikasi = $_POST['spesifikasi'];
    $satuan = $_POST['satuan'];
    $stok = (int)$_POST['stok'];

    $check = $pdo->prepare("SELECT id FROM items WHERE kode_barang = ?");
    $check->execute([$kode]);
    if ($check->fetch()) {
        $_SESSION['error'] = "Kode barang sudah digunakan!";
    } else {
        $pdo->prepare("INSERT INTO items (kode_barang, nama_barang, spesifikasi, satuan, stok) VALUES (?, ?, ?, ?, ?)")
            ->execute([$kode, $nama, $spesifikasi, $satuan, $stok]);
        $_SESSION['success'] = "Barang berhasil ditambahkan!";
    }
    header("Location: items.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $nama = $_POST['nama_barang'];
    $spesifikasi = $_POST['spesifikasi'];
    $satuan = $_POST['satuan'];
    $stok = (int)$_POST['stok'];

    $pdo->prepare("UPDATE items SET nama_barang=?, spesifikasi=?, satuan=?, stok=? WHERE id=?")
        ->execute([$nama, $spesifikasi, $satuan, $stok, $id]);
    $_SESSION['success'] = "Barang berhasil diperbarui!";
    header("Location: items.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $pdo->prepare("DELETE FROM items WHERE id = ?")->execute([$id]);
    $_SESSION['success'] = "Barang berhasil dihapus!";
    header("Location: items.php");
    exit;
}

$items = $pdo->query("SELECT * FROM items ORDER BY kode_barang ASC")->fetchAll();
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Kelola Master Barang</h4>
    <div class="d-flex gap-2">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal"><i class="bi bi-box-seam"></i> Tambah Barang</button>
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-download"></i> Export</button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="export_items.php?format=xls"><i class="bi bi-file-earmark-excel"></i> Export XLS</a></li>
                <li><a class="dropdown-item" href="export_items.php?format=csv"><i class="bi bi-file-earmark-text"></i> Export CSV</a></li>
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
                <tr><th>Kode</th><th>Nama Barang</th><th>Spesifikasi</th><th>Satuan</th><th>Stok</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($item['kode_barang']) ?></strong></td>
                    <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($item['spesifikasi'] ?: '-') ?></td>
                    <td><?= htmlspecialchars($item['satuan']) ?></td>
                    <td><span class="badge bg-<?= $item['stok'] > 0 ? 'success' : 'danger' ?>"><?= $item['stok'] ?></span></td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $item['id'] ?>"><i class="bi bi-pencil"></i></button>
                        <a href="?hapus=<?= $item['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus barang <?= htmlspecialchars($item['nama_barang']) ?>?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>

                <div class="modal fade" id="editModal<?= $item['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header"><h5 class="modal-title">Edit Barang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <input type="hidden" name="edit" value="1">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($item['nama_barang']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Spesifikasi</label>
                                        <textarea name="spesifikasi" class="form-control" rows="2"><?= htmlspecialchars($item['spesifikasi']) ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Satuan <span class="text-danger">*</span></label>
                                        <input type="text" name="satuan" class="form-control" value="<?= htmlspecialchars($item['satuan']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Stok</label>
                                        <input type="number" name="stok" class="form-control" value="<?= $item['stok'] ?>" min="0">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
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

<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header"><h5 class="modal-title">Tambah Barang Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="add" value="1">
                    <div class="mb-3">
                        <label class="form-label">Kode Barang <span class="text-danger">*</span></label>
                        <input type="text" name="kode_barang" class="form-control" placeholder="BRG-XXX" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Spesifikasi</label>
                        <textarea name="spesifikasi" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Satuan <span class="text-danger">*</span></label>
                        <input type="text" name="satuan" class="form-control" placeholder="pcs, kg, liter, dll" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" value="0" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
