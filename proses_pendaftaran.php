<?php
require_once __DIR__ . '/config/koneksi.php';

// Mengambil password dan mengenkripsinya
$password_asli = $_POST['password'] ?? '';

if ($password_asli == '') {
    die("Password mahasiswa wajib diisi.");
}

$password = password_hash($password_asli, PASSWORD_DEFAULT);

// Mengambil data dari formulir
$pilihan1 = $_POST['pilihan1'] ?? '';
$pilihan2 = $_POST['pilihan2'] ?? '';
$nama_lengkap = $_POST['nama_lengkap'] ?? '';
$nik = $_POST['nik'] ?? '';
$tempat_lahir = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$agama = $_POST['agama'] ?? '';
$nisn = $_POST['nisn'] ?? '';
$asal_sekolah = $_POST['asal_sekolah'] ?? '';
$jurusan_sekolah = $_POST['jurusan_sekolah'] ?? '';
$email = $_POST['email'] ?? '';
$no_hp = $_POST['no_hp'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$kelurahan = $_POST['kelurahan'] ?? '';
$rt_rw = $_POST['rt_rw'] ?? '';
$kecamatan = $_POST['kecamatan'] ?? '';
$kode_pos = $_POST['kode_pos'] ?? '';
$nama_ayah = $_POST['nama_ayah'] ?? '';
$pekerjaan_ayah = $_POST['pekerjaan_ayah'] ?? '';
$nama_ibu = $_POST['nama_ibu'] ?? '';
$pekerjaan_ibu = $_POST['pekerjaan_ibu'] ?? '';
$alamat_orang_tua = $_POST['alamat_orang_tua'] ?? '';
$suku = $_POST['suku'] ?? '';
$sumber_biaya = $_POST['sumber_biaya'] ?? '';
$sumber_informasi = $_POST['sumber_informasi'] ?? '';

if ($nama_lengkap == '') {
    die("Nama lengkap wajib diisi.");
}

// Upload foto
$foto = "";

if (isset($_FILES['pas_foto']) && $_FILES['pas_foto']['error'] == 0) {

    $folder = __DIR__ . '/uploads/';

    if (!is_dir($folder)) {
        mkdir($folder, 0775, true);
    }

    $ekstensi = strtolower(
        pathinfo($_FILES['pas_foto']['name'], PATHINFO_EXTENSION)
    );

    if (!in_array($ekstensi, ['jpg', 'jpeg', 'png'])) {
        die("Format foto harus JPG, JPEG, atau PNG.");
    }

    if ($_FILES['pas_foto']['size'] > 2 * 1024 * 1024) {
        die("Ukuran foto maksimal 2 MB.");
    }

    $foto = uniqid('foto_') . '.' . $ekstensi;

    if (!move_uploaded_file(
        $_FILES['pas_foto']['tmp_name'],
        $folder . $foto
    )) {
        die("Foto gagal diunggah.");
    }
}

// Menyimpan data dan password ke database
$sql = "INSERT INTO pendaftar (
    pilihan1, pilihan2, nama_lengkap, nik, tempat_lahir,
    tanggal_lahir, jenis_kelamin, agama, nisn, asal_sekolah,
    jurusan_sekolah, email, no_hp, alamat, kelurahan, rt_rw,
    kecamatan, kode_pos, nama_ayah, pekerjaan_ayah, nama_ibu,
    pekerjaan_ibu, alamat_orang_tua, suku, sumber_biaya,
    sumber_informasi, foto, password
) VALUES (" . implode(",", array_fill(0, 28, "?")) . ")";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query gagal: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    str_repeat("s", 28),
    $pilihan1, $pilihan2, $nama_lengkap, $nik, $tempat_lahir,
    $tanggal_lahir, $jenis_kelamin, $agama, $nisn, $asal_sekolah,
    $jurusan_sekolah, $email, $no_hp, $alamat, $kelurahan, $rt_rw,
    $kecamatan, $kode_pos, $nama_ayah, $pekerjaan_ayah, $nama_ibu,
    $pekerjaan_ibu, $alamat_orang_tua, $suku, $sumber_biaya,
    $sumber_informasi, $foto, $password
);

if (mysqli_stmt_execute($stmt)) {
    echo "<h2>Pendaftaran Berhasil!</h2>";
    echo "<p>Terima kasih, data pendaftaran Anda sudah tersimpan.</p>";
    echo "<a href='formulir.php'>Kembali ke Formulir</a>";
} else {
    echo "Pendaftaran gagal: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>