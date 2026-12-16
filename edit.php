<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/koneksi.php';

$id = $_GET['id'] ?? '';

if (!ctype_digit((string)$id) || $id <= 0) {
    die("ID mahasiswa tidak valid.");
}

$pesan = "";

// Mengambil data mahasiswa
$stmt = mysqli_prepare($conn, "SELECT * FROM pendaftar WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    die("Data mahasiswa tidak ditemukan.");
}

// Menyimpan perubahan
if (isset($_POST['update'])) {
    $nama = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);
    $pilihan1 = trim($_POST['pilihan1']);
    $pilihan2 = trim($_POST['pilihan2']);

    if ($nama === "") {
        $pesan = "Nama lengkap wajib diisi!";
    } else {
        $update = mysqli_prepare(
            $conn,
            "UPDATE pendaftar
             SET nama_lengkap = ?, email = ?, no_hp = ?,
                 pilihan1 = ?, pilihan2 = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "sssssi",
            $nama,
            $email,
            $no_hp,
            $pilihan1,
            $pilihan2,
            $id
        );

        if (mysqli_stmt_execute($update)) {
            header("Location: dashboard.php");
            exit;
        } else {
            $pesan = "Gagal memperbarui data.";
        }
    }
}

function aman($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 20px;
        }

        .container {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            background: #123c69;
            color: white;
            padding: 12px 20px;
            border: none;
            cursor: pointer;
        }

        .pesan {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Data Mahasiswa</h2>

    <p class="pesan"><?php echo aman($pesan); ?></p>

    <form method="POST">

        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap"
            value="<?php echo aman($data['nama_lengkap']); ?>"
            required>

        <label>Email</label>
        <input type="email" name="email"
            value="<?php echo aman($data['email']); ?>">

        <label>Nomor HP</label>
        <input type="text" name="no_hp"
            value="<?php echo aman($data['no_hp']); ?>">

        <label>Pilihan Program Studi 1</label>
        <input type="text" name="pilihan1"
            value="<?php echo aman($data['pilihan1']); ?>">

        <label>Pilihan Program Studi 2</label>
        <input type="text" name="pilihan2"
            value="<?php echo aman($data['pilihan2']); ?>">

        <button type="submit" name="update">
            Simpan Perubahan
        </button>

        <a href="dashboard.php">Kembali</a>

    </form>

</div>

</body>
</html>