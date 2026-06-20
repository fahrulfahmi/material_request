<?php
$allowed_roles = ['manager'];
require_once '../../config/app.php';
require_once '../../includes/auth_check.php';
$title = 'Approval Manager';
require_once '../../config/database.php';
require_once '../../includes/header.php';

$mrs = $pdo->query("SELECT mr.*, u.nama_lengkap, u.departemen, s.nama_lengkap as supervisor_nama FROM material_requests mr JOIN users u ON mr.user_id = u.id LEFT JOIN users s ON mr.supervisor_id = s.id WHERE mr.status = 'pending_manager' ORDER BY mr.created_at ASC")->fetchAll();
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Approval Material Request</h4>
    <span class="badge bg-warning text-dark fs-6 px-3 py-2"><?= count($mrs) ?> menunggu</span>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<?php if (count($mrs) === 0): ?>
<div class="card shadow-sm">
    <div class="card-body text-center py-5">
        <i class="bi bi-check-circle text-success" style="font-size:3rem;"></i>
        <p class="text-muted mt-3 mb-0">Tidak ada MR yang perlu diapproval. Semua sudah diproses.</p>
    </div>
</div>
<?php endif; ?>

<?php foreach ($mrs as $mr): ?>
<div class="card shadow-sm mb-3 border-0">
    <div class="card-body p-4">
        <div class="row g-3">
            <!-- Header -->
            <div class="col-12 d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="mb-1 fw-bold"><?= $mr['no_request'] ?></h5>
                    <div class="d-flex align-items-center gap-2 text-muted small">
                        <i class="bi bi-calendar3"></i> Dibuat <?= date('d M Y H:i', strtotime($mr['created_at'])) ?>
                        <i class="bi bi-person ms-2"></i> <?= $mr['departemen'] ?>
                    </div>
                </div>
            </div>

            <!-- Baris Detail: Pemohon + Barang + Jumlah -->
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

            <!-- Baris Info Tambahan -->
            <div class="col-12">
                <div class="row g-2">
                    <?php if ($mr['spesifikasi']): ?>
                    <div class="col-md-4">
                        <div class="small text-muted">Spesifikasi</div>
                        <span class="fw-medium"><?= htmlspecialchars($mr['spesifikasi']) ?></span>
                    </div>
                    <?php endif; ?>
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

            <!-- Catatan Supervisor -->
            <div class="col-12">
                <div class="p-3 rounded" style="background:#f0fdf4;border-left:3px solid #22c55e;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-check-circle text-success"></i>
                        <span class="small text-muted">Telah direview oleh Supervisor</span>
                        <?php if ($mr['supervisor_nama']): ?>
                            <span class="small text-muted">— <?= $mr['supervisor_nama'] ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($mr['supervisor_note']): ?>
                        <span><?= htmlspecialchars($mr['supervisor_note']) ?></span>
                    <?php else: ?>
                        <span class="text-muted fst-italic">Tidak ada catatan dari supervisor</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Keterangan Karyawan -->
            <?php if ($mr['keterangan']): ?>
            <div class="col-12">
                <div class="p-3 rounded" style="background:#f8f9fb;">
                    <div class="small text-muted mb-1"><i class="bi bi-chat-dots"></i> Keterangan Pemohon</div>
                    <span><?= htmlspecialchars($mr['keterangan']) ?></span>
                </div>
            </div>
            <?php endif; ?>

            <!-- Actions -->
            <div class="col-12 border-top pt-3 d-flex gap-2 justify-content-end">
                <button class="btn btn-outline-danger px-4" data-bs-toggle="modal" data-bs-target="#rejectModal<?= $mr['id'] ?>">
                    <i class="bi bi-x-lg me-1"></i> Tolak
                </button>
                <button class="btn btn-success px-4" data-bs-toggle="modal" data-bs-target="#approveModal<?= $mr['id'] ?>">
                    <i class="bi bi-check-lg me-1"></i> Setujui
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal<?= $mr['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= BASE_URL ?>/proses/approval.php" method="POST">
                <input type="hidden" name="mr_id" value="<?= $mr['id'] ?>">
                <input type="hidden" name="action" value="approve_manager">
                <div class="modal-body text-center py-4">
                    <div class="mb-3">
                        <i class="bi bi-shield-check text-success" style="font-size:3.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Setujui Material Request</h5>
                    <p class="text-muted small mb-3">Anda akan menyetujui permintaan barang berikut:</p>
                    <div class="bg-light rounded p-3 mb-3 text-start">
                        <div class="row g-2 small">
                            <div class="col-5 text-muted">No Request</div>
                            <div class="col-7 fw-medium"><?= $mr['no_request'] ?></div>
                            <div class="col-5 text-muted">Pemohon</div>
                            <div class="col-7 fw-medium"><?= $mr['nama_lengkap'] ?></div>
                            <div class="col-5 text-muted">Departemen</div>
                            <div class="col-7 fw-medium"><?= $mr['departemen'] ?></div>
                            <div class="col-5 text-muted">Barang</div>
                            <div class="col-7 fw-medium"><?= $mr['nama_barang'] ?> (<?= $mr['jumlah'] ?> <?= $mr['satuan'] ?>)</div>
                            <div class="col-5 text-muted">Tujuan</div>
                            <div class="col-7 fw-medium"><?= htmlspecialchars($mr['tujuan_penggunaan']) ?></div>
                        </div>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label fw-medium">Catatan <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea name="note" class="form-control" rows="2" placeholder="Tambahkan catatan anggaran atau prioritas..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-center pb-4">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-lg me-1"></i> Ya, Setujui</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal<?= $mr['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= BASE_URL ?>/proses/approval.php" method="POST">
                <input type="hidden" name="mr_id" value="<?= $mr['id'] ?>">
                <input type="hidden" name="action" value="reject">
                <div class="modal-body text-center py-4">
                    <div class="mb-3">
                        <i class="bi bi-shield-x text-danger" style="font-size:3.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Tolak Material Request</h5>
                    <p class="text-muted small mb-3">Anda akan menolak permintaan barang berikut:</p>
                    <div class="bg-light rounded p-3 mb-3 text-start">
                        <div class="row g-2 small">
                            <div class="col-5 text-muted">No Request</div>
                            <div class="col-7 fw-medium"><?= $mr['no_request'] ?></div>
                            <div class="col-5 text-muted">Pemohon</div>
                            <div class="col-7 fw-medium"><?= $mr['nama_lengkap'] ?></div>
                            <div class="col-5 text-muted">Barang</div>
                            <div class="col-7 fw-medium"><?= $mr['nama_barang'] ?></div>
                        </div>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label fw-medium">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="note" class="form-control" rows="3" required placeholder="Tuliskan alasan penolakan (anggaran, prioritas, dll)..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-center pb-4">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger px-4"><i class="bi bi-x-lg me-1"></i> Ya, Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php require_once '../../includes/footer.php'; ?>
