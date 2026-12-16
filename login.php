<?php
session_start();
require_once 'config/koneksi.php';

$pesan = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_prepare(
        $conn,
        "SELECT * FROM admin WHERE username = ? AND password = ?"
    );

    mysqli_stmt_bind_param($query, "ss", $username, $password);
    mysqli_stmt_execute($query);

    $hasil = mysqli_stmt_get_result($query);

    if (mysqli_num_rows($hasil) > 0) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - USN Papua</title>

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
        <h2>Login Admin</h2>
        <p style="text-align:center;">USN Papua</p>

        <p class="pesan">
            <?php echo htmlspecialchars($pesan); ?>
        </p>

        <form method="POST">
            <input type="text" name="username"
                   placeholder="Username" required>

            <input type="password" name="password"
                   placeholder="Password" required>

            <button type="submit" name="login">
                Masuk
            </button>
        </form>
    </div>
</body>
</html>