<div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="sidebarOffcanvas">
    <div class="offcanvas-header border-bottom">
        <h6 class="mb-0 fw-semibold">Menu</h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-3">
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/admin/users.php"><i class="bi bi-people"></i> Kelola User</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/admin/items.php"><i class="bi bi-box-seam"></i> Kelola Barang</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/storekeeper/history.php"><i class="bi bi-clock-history"></i> Histori Stok</a></li>
            <?php elseif ($_SESSION['role'] === 'karyawan'): ?>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/karyawan/create.php"><i class="bi bi-plus-circle"></i> Buat MR Baru</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/karyawan/index.php"><i class="bi bi-list-check"></i> Daftar MR Saya</a></li>
            <?php elseif ($_SESSION['role'] === 'supervisor'): ?>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/supervisor/index.php"><i class="bi bi-check-circle"></i> Persetujuan MR</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/supervisor/history.php"><i class="bi bi-clock-history"></i> Histori Approval</a></li>
            <?php elseif ($_SESSION['role'] === 'manager'): ?>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/manager/index.php"><i class="bi bi-check-square"></i> Approval MR</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/manager/history.php"><i class="bi bi-clock-history"></i> Histori Approval</a></li>
            <?php elseif ($_SESSION['role'] === 'storekeeper'): ?>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/storekeeper/index.php"><i class="bi bi-archive"></i> MR Disetujui</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/storekeeper/pr_list.php"><i class="bi bi-cart"></i> Purchase Requisition</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/storekeeper/history.php"><i class="bi bi-clock-history"></i> Histori Stok</a></li>
            <?php elseif ($_SESSION['role'] === 'purchasing'): ?>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/purchasing/index.php"><i class="bi bi-truck"></i> Purchase Order</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/purchasing/pr_list.php"><i class="bi bi-file-text"></i> Daftar PR</a></li>
            <?php endif; ?>
        </ul>
        <hr>
        <div class="small text-muted">
            <i class="bi bi-person-badge"></i> <?= $_SESSION['nama_lengkap'] ?><br>
            <span class="badge bg-secondary mt-1"><?= $_SESSION['role'] ?></span>
        </div>
    </div>
</div>

<div class="col-md-2 sidebar d-none d-md-block p-3">
    <h6 class="text-muted text-uppercase small fw-bold">Menu</h6>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/admin/users.php"><i class="bi bi-people"></i> Kelola User</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/admin/items.php"><i class="bi bi-box-seam"></i> Kelola Barang</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/storekeeper/history.php"><i class="bi bi-clock-history"></i> Histori Stok</a></li>
        <?php elseif ($_SESSION['role'] === 'karyawan'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/karyawan/create.php"><i class="bi bi-plus-circle"></i> Buat MR Baru</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/karyawan/index.php"><i class="bi bi-list-check"></i> Daftar MR Saya</a></li>
        <?php elseif ($_SESSION['role'] === 'supervisor'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/supervisor/index.php"><i class="bi bi-check-circle"></i> Persetujuan MR</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/supervisor/history.php"><i class="bi bi-clock-history"></i> Histori Approval</a></li>
        <?php elseif ($_SESSION['role'] === 'manager'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/manager/index.php"><i class="bi bi-check-square"></i> Approval MR</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/manager/history.php"><i class="bi bi-clock-history"></i> Histori Approval</a></li>
        <?php elseif ($_SESSION['role'] === 'storekeeper'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/storekeeper/index.php"><i class="bi bi-archive"></i> MR Disetujui</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/storekeeper/pr_list.php"><i class="bi bi-cart"></i> Purchase Requisition</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/storekeeper/history.php"><i class="bi bi-clock-history"></i> Histori Stok</a></li>
        <?php elseif ($_SESSION['role'] === 'purchasing'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/purchasing/index.php"><i class="bi bi-truck"></i> Purchase Order</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/modules/purchasing/pr_list.php"><i class="bi bi-file-text"></i> Daftar PR</a></li>
        <?php endif; ?>
    </ul>
    <hr>
    <div class="small text-muted">
        <i class="bi bi-person-badge"></i> <?= $_SESSION['nama_lengkap'] ?><br>
        <span class="badge bg-secondary mt-1"><?= $_SESSION['role'] ?></span>
    </div>
</div>

<div class="col-md-10 main-content p-4">
