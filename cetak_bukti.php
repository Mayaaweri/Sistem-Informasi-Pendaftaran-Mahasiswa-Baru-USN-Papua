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
    "SELECT id, nama_lengkap, email, no_hp,
            pilihan1, pilihan2, status_pendaftaran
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

function aman($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Bukti Pendaftaran USN Papua</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #eef2f7;
    padding: 30px;
}

.container {
    max-width: 750px;
    margin: auto;
    background: white;
    padding: 35px;
    border-radius: 10px;
    box-shadow: 0 2px 10px #ccc;
}

h2, h3 {
    text-align: center;
    color: #123c69;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}

td {
    padding: 13px;
    border-bottom: 1px solid #ddd;
}

td:first-child {
    font-weight: bold;
    width: 40%;
}

.tombol {
    background: #123c69;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 20px;
    text-decoration: none;
    display: inline-block;
}

.status {
    text-align: center;
    font-weight: bold;
    padding: 12px;
    margin-top: 20px;
}

@media print {
    body {
        background: white;
        padding: 0;
    }

    .container {
        box-shadow: none;
        max-width: 100%;
    }

    .tombol {
        display: none;
    }
}
</style>
</head>

<body>

<div class="container">

    <h2>UNIVERSITAS SEBELAS NOVEMBER PAPUA</h2>
    <h3>BUKTI PENDAFTARAN MAHASISWA BARU</h3>

    <p>Dengan ini dinyatakan bahwa data pendaftaran mahasiswa adalah sebagai berikut:</p>

    <table>
        <tr>
            <td>ID Mahasiswa</td>
            <td><?php echo aman($data['id']); ?></td>
        </tr>

        <tr>
            <td>Nama Lengkap</td>
            <td><?php echo aman($data['nama_lengkap']); ?></td>
        </tr>

        <tr>
            <td>Email</td>
            <td><?php echo aman($data['email']); ?></td>
        </tr>

        <tr>
            <td>Nomor HP</td>
            <td><?php echo aman($data['no_hp']); ?></td>
        </tr>

        <tr>
            <td>Pilihan Program Studi 1</td>
            <td><?php echo aman($data['pilihan1']); ?></td>
        </tr>

        <tr>
            <td>Pilihan Program Studi 2</td>
            <td><?php echo aman($data['pilihan2']); ?></td>
        </tr>
    </table>

    <div class="status">
        Status Pendaftaran:
        <?php echo aman($data['status_pendaftaran']); ?>
    </div>

    <p style="text-align:right; margin-top:40px;">
        Papua, <?php echo date('d-m-Y'); ?>
        <br><br><br>
        Mahasiswa Pendaftar
    </p>

    <button class="tombol" onclick="window.print()">
        Cetak / Simpan PDF
    </button>

    <a href="dashboard_mahasiswa.php" class="tombol">
        Kembali
    </a>

</div>

</body>
</html>