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
    "SELECT id, nama_lengkap, email, no_hp, pilihan1, pilihan2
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
<title>Data Pendaftaran Mahasiswa</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f0f4f8;
    margin: 0;
    padding: 30px;
}

.container {
    max-width: 750px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 8px #ddd;
}

h2 {
    color: #123c69;
    text-align: center;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}

td {
    padding: 14px;
    border-bottom: 1px solid #ddd;
}

td:first-child {
    font-weight: bold;
    width: 40%;
}

a {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 20px;
    background: #123c69;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
</style>
</head>

<body>

<div class="container">

    <h2>Data Pendaftaran Mahasiswa</h2>

    <p>Berikut adalah data pendaftaran Anda:</p>

    <table>

        <tr>
            <td>ID Mahasiswa</td>
            <td><?php echo htmlspecialchars($data['id']); ?></td>
        </tr>

        <tr>
            <td>Nama Lengkap</td>
            <td><?php echo htmlspecialchars($data['nama_lengkap']); ?></td>
        </tr>

        <tr>
            <td>Email</td>
            <td><?php echo htmlspecialchars($data['email']); ?></td>
        </tr>

        <tr>
            <td>Nomor HP</td>
            <td><?php echo htmlspecialchars($data['no_hp'] ?? ''); ?></td>
        </tr>

        <tr>
            <td>Pilihan Program Studi 1</td>
            <td><?php echo htmlspecialchars($data['pilihan1'] ?? ''); ?></td>
        </tr>

        <tr>
            <td>Pilihan Program Studi 2</td>
            <td><?php echo htmlspecialchars($data['pilihan2'] ?? ''); ?></td>
        </tr>

    </table>

    <a href="dashboard_mahasiswa.php">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>