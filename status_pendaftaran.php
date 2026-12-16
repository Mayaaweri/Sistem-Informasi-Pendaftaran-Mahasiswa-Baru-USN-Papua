<?php
session_start();

if (!isset($_SESSION['mahasiswa_id'])) {
    header("Location: login_mahasiswa.php");
    exit;
}

require_once 'config/koneksi.php';

$id = $_SESSION['mahasiswa_id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, nama_lengkap, email, status_pendaftaran
     FROM pendaftar
     WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    die("Data pendaftaran tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Status Pendaftaran</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f0f4f8;
    padding: 30px;
}

.container {
    max-width: 650px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 10px #ddd;
}

h2 {
    color: #123c69;
    text-align: center;
}

.info {
    line-height: 2.2;
}

.status-menunggu {
    background: #fff3cd;
    color: #856404;
}

.status-diterima {
    background: #d4edda;
    color: #155724;
}

.status-ditolak {
    background: #f8d7da;
    color: #721c24;
}

.status {
    padding: 15px;
    text-align: center;
    border-radius: 6px;
    font-weight: bold;
    margin-top: 20px;
}

a {
    display: inline-block;
    background: #123c69;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 20px;
}
</style>
</head>

<body>

<div class="container">

    <h2>Status Pendaftaran Mahasiswa</h2>

    <div class="info">

        <p><b>ID Mahasiswa:</b>
        <?php echo htmlspecialchars($data['id']); ?></p>

        <p><b>Nama:</b>
        <?php echo htmlspecialchars($data['nama_lengkap']); ?></p>

        <p><b>Email:</b>
        <?php echo htmlspecialchars($data['email']); ?></p>

    </div>

    <?php
$status = $data['status_pendaftaran'];

if ($status == 'Diterima') {
    $warna = 'status-diterima';
} elseif ($status == 'Ditolak') {
    $warna = 'status-ditolak';
} else {
    $warna = 'status-menunggu';
}
?>

<div class="status <?php echo $warna; ?>">
    Status:
    <?php echo htmlspecialchars($status); ?>
</div>

    <a href="dashboard_mahasiswa.php">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>