
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . '/config/koneksi.php';
// Proses mengubah status pendaftaran
if (isset($_POST['ubah_status'])) {

    $id = (int) $_POST['id'];
    $status = $_POST['status_pendaftaran'];

    $statusDiizinkan = [
        'Menunggu Verifikasi',
        'Diterima',
        'Ditolak'
    ];

    if ($id > 0 && in_array($status, $statusDiizinkan, true)) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE pendaftar
             SET status_pendaftaran = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        header("Location: dashboard.php?status=berhasil");
        exit;
    }
}

// Menghitung jumlah pendaftar
$queryJumlah = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pendaftar");
$dataJumlah = mysqli_fetch_assoc($queryJumlah);
$totalPendaftar = $dataJumlah['total'];

// Mengambil data pendaftar
$queryPendaftar = mysqli_query(
    $conn,
    "SELECT * FROM pendaftar ORDER BY id DESC"
);

function aman($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - USN Papua</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 20px;
        }

        .header {
            background: #123c69;
            color: white;
            padding: 25px;
            border-radius: 10px;
        }

        .jumlah {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            width: 220px;
        }

        .jumlah h2 {
            color: #123c69;
        }

        .tabel {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #123c69;
            color: white;
        }

        img {
            width: 65px;
            height: 80px;
            object-fit: cover;
        }

        .tombol {
            display: inline-block;
            background: #123c69;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Dashboard Admin</h1>
        <p>Sistem Informasi Pendaftaran Mahasiswa Baru USN-Papua</p>
   <a href="logout.php" style="
        display:inline-block;
        background:#dc3545;
        color:white;
        padding:10px 15px;
        text-decoration:none;
        border-radius:5px;">
        Logout
    </a>
    </div>

    <div class="jumlah">
        <h3>Total Pendaftar</h3>
        <h2><?php echo $totalPendaftar; ?> Mahasiswa</h2>
    </div>

    <div class="tabel">
        <h2>Data Mahasiswa Pendaftar</h2>

        <a href="formulir.php" class="tombol">
            Tambah Pendaftar
            <a href="laporan.php" class="tombol">
    Laporan Pendaftaran
    
        </a>

        <table>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Pilihan 1</th>
                <th>Pilihan 2</th>
<th>Status Pendaftaran</th>
<th>Aksi</th>
            </tr>

            <?php
            $no = 1;

            while ($data = mysqli_fetch_assoc($queryPendaftar)) {
            ?>

            <tr>
                <td><?php echo $no++; ?></td>

                <td>
                    <?php if (!empty($data['foto'])) { ?>
                        <img src="uploads/<?php echo rawurlencode($data['foto']); ?>">
                    <?php } else { ?>
                        Tidak ada foto
                    <?php } ?>
                </td>

                <td><?php echo aman($data['nama_lengkap']); ?></td>
                <td><?php echo aman($data['email']); ?></td>
                <td><?php echo aman($data['no_hp']); ?></td>
                <td><?php echo aman($data['pilihan1']); ?></td>
                <td><?php echo aman($data['pilihan2']); ?></td>
                <td>
    <form method="POST">

        <input type="hidden"
               name="id"
               value="<?php echo (int)$data['id']; ?>">

        <select name="status_pendaftaran">

            <option value="Menunggu Verifikasi"
                <?php echo (($data['status_pendaftaran'] ?? '') == 'Menunggu Verifikasi') ? 'selected' : ''; ?>>
                Menunggu Verifikasi
            </option>

            <option value="Diterima"
                <?php echo (($data['status_pendaftaran'] ?? '') == 'Diterima') ? 'selected' : ''; ?>>
                Diterima
            </option>

            <option value="Ditolak"
                <?php echo (($data['status_pendaftaran'] ?? '') == 'Ditolak') ? 'selected' : ''; ?>>
                Ditolak
            </option>

        </select>

        <button type="submit" name="ubah_status">
            Simpan
        </button>

    </form>
</td>
                <td>
    <a href="edit.php?id=<?php echo $data['id']; ?>">
        Edit
    </a>

    |

    <a href="hapus.php?id=<?php echo $data['id']; ?>"
       onclick="return confirm('Yakin ingin menghapus data ini?')">
        Hapus
    </a>
</td>
            </tr>

            <?php } ?>

        </table>
    </div>

</body>
</html>