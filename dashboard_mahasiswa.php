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
    "SELECT id, nama_lengkap, email
     FROM pendaftar
     WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$mahasiswa = mysqli_fetch_assoc($hasil);

if (!$mahasiswa) {
    session_destroy();
    header("Location: login_mahasiswa.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Mahasiswa USN Papua</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f0f4f8;
}

.sidebar {
    width: 240px;
    height: 100vh;
    background: #123c69;
    color: white;
    position: fixed;
    padding: 25px 20px;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 35px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 14px;
    margin-bottom: 10px;
    border-radius: 6px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #24588b;
}

.main {
    margin-left: 240px;
    padding: 30px;
}

.header {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
    box-shadow: 0 2px 8px #ddd;
}

.header h2 {
    color: #123c69;
    margin: 0;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px #ddd;
}

.card h3 {
    color: #123c69;
}

.profil {
    display: flex;
    gap: 15px;
    align-items: center;
}

.avatar {
    width: 65px;
    height: 65px;
    background: #123c69;
    color: white;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 25px;
}

.info {
    line-height: 1.8;
}

@media(max-width: 650px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .sidebar h2 {
        margin-bottom: 15px;
    }

    .main {
        margin-left: 0;
        padding: 15px;
    }
}
</style>
</head>

<body>

<div class="sidebar">

    <h2>USN PAPUA</h2>

    <a href="#dashboard" class="active">Dashboard</a>

<a href="#profil">Profil Mahasiswa</a>

<a href="data_pendaftaran.php">Data Pendaftaran</a>

<a href="status_pendaftaran.php">Status Pendaftaran</a>

<a href="logout_mahasiswa.php">Keluar</a>
</div>

<div class="main">

    <div class="header" id="dashboard">
        <h2>Dashboard Mahasiswa</h2>
        <p>Sistem Informasi Pendaftaran Mahasiswa Baru USN Papua</p>
    </div>

    <div class="card">

        <div class="profil">

            <div class="avatar">
                <?php
                echo strtoupper(substr($mahasiswa['nama_lengkap'], 0, 1));
                ?>
            </div>

            <div>
                <h3>
                    Selamat Datang,
                    <?php echo htmlspecialchars($mahasiswa['nama_lengkap']); ?>
                </h3>

                <p>Mahasiswa USN Papua</p>
            </div>

        </div>

    </div>

    <div class="card" id="profil">

        <h3>Profil Mahasiswa</h3>

        <div class="info">

            <p>
                <b>ID Mahasiswa:</b>
                <?php echo htmlspecialchars($mahasiswa['id']); ?>
            </p>

            <p>
                <b>Nama Lengkap:</b>
                <?php echo htmlspecialchars($mahasiswa['nama_lengkap']); ?>
            </p>

            <p>
                <b>Email:</b>
                <?php echo htmlspecialchars($mahasiswa['email']); ?>
            </p>

        </div>

    </div>

    <div class="card">

        <h3>Informasi</h3>

        <p>
            Selamat datang di Sistem Informasi Pendaftaran
            Mahasiswa Baru USN Papua.
        </p>

        <p>
            Silakan gunakan menu Dashboard dan Profil Mahasiswa
            untuk melihat informasi akun Anda.
        </p>

    </div>

</div>

</body>
</html>
