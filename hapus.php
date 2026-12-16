<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/koneksi.php';

$id = $_GET['id'] ?? '';

if (!ctype_digit((string)$id) || (int)$id <= 0) {
    die("ID mahasiswa tidak valid.");
}

// Menghapus data berdasarkan ID
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM pendaftar WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: dashboard.php");
    exit;
} else {
    echo "Gagal menghapus data mahasiswa.";
}
?>