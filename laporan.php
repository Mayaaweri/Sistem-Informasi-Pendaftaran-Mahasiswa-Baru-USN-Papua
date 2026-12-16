<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/koneksi.php';

$query = mysqli_query(
    $conn,
    "SELECT * FROM pendaftar ORDER BY id DESC"
);

$total = mysqli_num_rows($query);

function aman($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendaftaran USN Papua</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 25px;
        }

        h2, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #ddd;
        }

        .tombol {
            padding: 10px 15px;
            background: #123c69;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        @media print {
            .tombol {
                display: none;
            }
        }
    </style>
</head>

<body>

    <h2>LAPORAN PENDAFTARAN MAHASISWA BARU</h2>
    <p>USN-Papua</p>

    <p>Total Pendaftar: <?php echo $total; ?> Mahasiswa</p>

    <button class="tombol" onclick="window.print()">
        Cetak Laporan
    </button>

    <a href="dashboard.php" class="tombol">
        Kembali
    </a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>NIK</th>
            <th>Email</th>
            <th>No. HP</th>
            <th>Program Studi 1</th>
            <th>Program Studi 2</th>
        </tr>

        <?php
        $no = 1;

        while ($data = mysqli_fetch_assoc($query)) {
        ?>

        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo aman($data['nama_lengkap']); ?></td>
            <td><?php echo aman($data['nik']); ?></td>
            <td><?php echo aman($data['email']); ?></td>
            <td><?php echo aman($data['no_hp']); ?></td>
            <td><?php echo aman($data['pilihan1']); ?></td>
            <td><?php echo aman($data['pilihan2']); ?></td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>