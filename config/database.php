<?php
$host = 'localhost';
$dbname = 'material_req';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

function generateNoRequest($pdo) {
    $prefix = 'MR-' . date('Ymd-');
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM material_requests WHERE no_request LIKE '$prefix%'");
    $row = $stmt->fetch();
    $num = str_pad($row['total'] + 1, 4, '0', STR_PAD_LEFT);
    return $prefix . $num;
}

function generateNoPR($pdo) {
    $prefix = 'PR-' . date('Ymd-');
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM purchase_requisitions WHERE no_pr LIKE '$prefix%'");
    $row = $stmt->fetch();
    $num = str_pad($row['total'] + 1, 4, '0', STR_PAD_LEFT);
    return $prefix . $num;
}

function generateNoPO($pdo) {
    $prefix = 'PO-' . date('Ymd-');
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM purchase_orders WHERE no_po LIKE '$prefix%'");
    $row = $stmt->fetch();
    $num = str_pad($row['total'] + 1, 4, '0', STR_PAD_LEFT);
    return $prefix . $num;
}
