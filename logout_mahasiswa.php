<?php
session_start();

unset($_SESSION['mahasiswa_id']);
unset($_SESSION['mahasiswa_nama']);

header("Location: login_mahasiswa.php");
exit;
?>