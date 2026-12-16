<?php
session_start();

require_once 'config/koneksi.php';

$pesan = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, nama_lengkap, email, password
         FROM pendaftar
         WHERE email = ?
         ORDER BY id DESC
         LIMIT 1"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $mahasiswa = mysqli_fetch_assoc($hasil);

    if ($mahasiswa && password_verify($password, $mahasiswa['password'])) {

        $_SESSION['mahasiswa_id'] = $mahasiswa['id'];
        $_SESSION['mahasiswa_nama'] = $mahasiswa['nama_lengkap'];

        header("Location: dashboard_mahasiswa.php");
        exit;

    } else {
        $pesan = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Mahasiswa - USN Papua</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eaf0f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login {
            background: white;
            padding: 30px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0 3px 12px #aaa;
        }

        h2 {
            text-align: center;
            color: #123c69;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #123c69;
            color: white;
            border: none;
            cursor: pointer;
        }

        .pesan {
            color: red;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="login">

    <h2>Login Mahasiswa</h2>
    <p style="text-align:center;">USN Papua</p>

    <p class="pesan">
        <?php echo htmlspecialchars($pesan); ?>
    </p>

    <form method="POST">

        <input type="email"
               name="email"
               placeholder="Masukkan Email"
               required>

        <input type="password"
               name="password"
               placeholder="Masukkan Password"
               required>

        <button type="submit" name="login">
            Masuk
        </button>

    </form>

    <p style="text-align:center;">
        <a href="formulir.php">Daftar Mahasiswa Baru</a>
    </p>

</div>

</body>
</html>