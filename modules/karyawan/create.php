<?php
$allowed_roles = ['karyawan'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
$title = 'Buat Material Request';
require_once '../../config/database.php';
require_once '../../includes/header.php';

$items = $pdo->query("SELECT * FROM items ORDER BY nama_barang ASC")->fetchAll();
?>
<?php require_once '../../includes/sidebar.php'; ?>

<h4 class="mb-3">Form Material Request</h4>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/proses/mr.php" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                    <select name="item_id" id="item_id" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php foreach ($items as $item): ?>
                            <option value="<?= $item['id'] ?>"
                                data-nama="<?= htmlspecialchars($item['nama_barang']) ?>"
                                data-spesifikasi="<?= htmlspecialchars($item['spesifikasi']) ?>"
                                data-satuan="<?= htmlspecialchars($item['satuan']) ?>"
                                data-stok="<?= $item['stok'] ?>">
                                [<?= $item['kode_barang'] ?>] <?= $item['nama_barang'] ?> (stok: <?= $item['stok'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                    <input type="text" name="nama_barang" id="nama_barang" class="form-control" readonly required>
                </div>
                <div class="col-12 mb-3" id="stok_info" style="display:none;">
                    <div class="rounded p-3 d-flex align-items-center gap-3" id="stok_info_body">
                        <i class="bi bi-box-seam fs-4"></i>
                        <div>
                            <div class="small text-muted">Stok Tersedia</div>
                            <strong id="stok_value" style="font-size:18px;">0</strong>
                            <span id="stok_satuan" class="text-muted"></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Spesifikasi</label>
                    <textarea name="spesifikasi" id="spesifikasi" class="form-control" rows="2" readonly></textarea>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                    <input type="number" name="jumlah" class="form-control" min="1" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Satuan <span class="text-danger">*</span></label>
                    <input type="text" name="satuan" id="satuan" class="form-control" readonly required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Kebutuhan <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_kebutuhan" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tujuan Penggunaan <span class="text-danger">*</span></label>
                    <input type="text" name="tujuan_penggunaan" class="form-control" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Kirim MR</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<script>
document.getElementById('item_id').addEventListener('change', function() {
    var opt = this.options[this.selectedIndex];
    document.getElementById('nama_barang').value = opt.dataset.nama || '';
    document.getElementById('spesifikasi').value = opt.dataset.spesifikasi || '';
    document.getElementById('satuan').value = opt.dataset.satuan || '';

    var stok = parseInt(opt.dataset.stok || 0);
    var satuan = opt.dataset.satuan || '';
    var info = document.getElementById('stok_info');
    var body = document.getElementById('stok_info_body');

    if (opt.value) {
        info.style.display = 'block';
        document.getElementById('stok_value').textContent = stok;
        document.getElementById('stok_satuan').textContent = satuan;

        body.className = 'rounded p-3 d-flex align-items-center gap-3 ';
        if (stok === 0) {
            body.classList.add('bg-danger', 'bg-opacity-10', 'text-danger');
        } else if (stok < 10) {
            body.classList.add('bg-warning', 'bg-opacity-10', 'text-warning-emphasis');
        } else {
            body.classList.add('bg-success', 'bg-opacity-10', 'text-success-emphasis');
        }
    } else {
        info.style.display = 'none';
    }
});
</script>

<?php require_once '../../includes/footer.php'; ?>
