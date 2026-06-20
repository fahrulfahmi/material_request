<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "/login.php");
    exit;
}

$allowed_roles = isset($allowed_roles) ? $allowed_roles : [];
if (!empty($allowed_roles) && !in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: " . BASE_URL . "/dashboard.php");
    exit;
}
