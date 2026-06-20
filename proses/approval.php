<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$mr_id = $_POST['mr_id'] ?? 0;
$action = $_POST['action'] ?? '';
$note = $_POST['note'] ?? '';
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$mr = $pdo->prepare("SELECT * FROM material_requests WHERE id = ?");
$mr->execute([$mr_id]);
$mr = $mr->fetch();

if (!$mr) {
    $_SESSION['error'] = "MR tidak ditemukan!";
    header("Location: ../dashboard.php");
    exit;
}

if ($action === 'approve_supervisor' && $role === 'supervisor') {
    $stmt = $pdo->prepare("UPDATE material_requests SET status = 'pending_manager', supervisor_id = ?, supervisor_note = ?, supervisor_at = NOW() WHERE id = ?");
    $stmt->execute([$user_id, $note, $mr_id]);
    $_SESSION['success'] = "MR {$mr['no_request']} disetujui dan diteruskan ke Manager.";
    header("Location: ../modules/supervisor/index.php");

} elseif ($action === 'approve_manager' && $role === 'manager') {
    $stmt = $pdo->prepare("UPDATE material_requests SET status = 'approved', manager_id = ?, manager_note = ?, manager_at = NOW() WHERE id = ?");
    $stmt->execute([$user_id, $note, $mr_id]);
    $_SESSION['success'] = "MR {$mr['no_request']} disetujui. Diteruskan ke Gudang.";
    header("Location: ../modules/manager/index.php");

} elseif ($action === 'reject') {
    $stmt = $pdo->prepare("UPDATE material_requests SET status = 'rejected', catatan_penolakan = ? WHERE id = ?");
    $stmt->execute([$note, $mr_id]);
    $_SESSION['success'] = "MR {$mr['no_request']} ditolak.";
    $redirect = ($role === 'supervisor') ? '../modules/supervisor/index.php' : '../modules/manager/index.php';
    header("Location: $redirect");

} else {
    header("Location: ../dashboard.php");
}
exit;
