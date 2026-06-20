<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$item_id = $_POST['item_id'] ?? null;
$nama_barang = $_POST['nama_barang'] ?? '';
$spesifikasi = $_POST['spesifikasi'] ?? '';
$jumlah = $_POST['jumlah'] ?? 0;
$satuan = $_POST['satuan'] ?? '';
$tanggal_kebutuhan = $_POST['tanggal_kebutuhan'] ?? null;
$tujuan_penggunaan = $_POST['tujuan_penggunaan'] ?? '';
$keterangan = $_POST['keterangan'] ?? '';

if (empty($nama_barang) || $jumlah <= 0 || empty($tujuan_penggunaan)) {
    $_SESSION['error'] = "Harap isi semua field yang wajib!";
    header("Location: ../modules/karyawan/create.php");
    exit;
}

$no_request = generateNoRequest($pdo);

$stmt = $pdo->prepare("INSERT INTO material_requests (no_request, user_id, item_id, nama_barang, spesifikasi, jumlah, satuan, tanggal_kebutuhan, tujuan_penggunaan, keterangan, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending_supervisor')");
$stmt->execute([$no_request, $user_id, $item_id, $nama_barang, $spesifikasi, $jumlah, $satuan, $tanggal_kebutuhan, $tujuan_penggunaan, $keterangan]);

$_SESSION['success'] = "Material Request berhasil dibuat! No: $no_request";
header("Location: ../modules/karyawan/index.php");
exit;
