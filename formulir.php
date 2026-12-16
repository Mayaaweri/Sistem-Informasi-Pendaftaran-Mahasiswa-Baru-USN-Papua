<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran Mahasiswa Baru</title>
</head>

<body>

<h1>FORMULIR PENDAFTARAN MAHASISWA BARU</h1>

<p>Tahun Akademik 2025 / 2026</p>

<hr>

<form action="proses_pendaftaran.php" method="POST"enctype="multipart/form-data">

    <h2>1. Program Studi yang Dipilih</h2>

    <label>Pilihan Program Studi 1:</label>
    <br>

    <select name="pilihan1" required>
        <option value="">-- Pilih Program Studi --</option>
        <option>S1 Teknik Informatika</option>
        <option>S1 Sistem Informasi</option>
        <option>S1 Teknologi Pangan dan Hasil Pertanian</option>
        <option>S1 Manajemen</option>
        <option>S1 Hukum</option>
    </select>

    <br><br>

    <label>Pilihan Program Studi 2:</label>
    <br>

    <select name="pilihan2">
        <option value="">-- Pilihan Kedua --</option>
        <option>S1 Teknik Informatika</option>
        <option>S1 Sistem Informasi</option>
        <option>S1 Teknologi Pangan dan Hasil Pertanian</option>
        <option>S1 Manajemen</option>
        <option>S1 Hukum</option>
    </select>

    <h2>2. Data Pribadi</h2>

    <label>Nama Lengkap:</label>
    <br>
    <input type="text" name="nama_lengkap" required>

    <br><br>

    <label>NIK:</label>
    <br>
    <input type="text" name="nik" required>

    <br><br>

    <label>Tempat Lahir:</label>
    <br>
    <input type="text" name="tempat_lahir" required>

    <br><br>

    <label>Tanggal Lahir:</label>
    <br>
    <input type="date" name="tanggal_lahir" required>

    <br><br>

    <label>Jenis Kelamin:</label>
    <br>

    <select name="jenis_kelamin" required>
        <option value="">-- Pilih --</option>
        <option>Laki-Laki</option>
        <option>Perempuan</option>
    </select>

    <br><br>

    <label>Agama:</label>
    <br>

    <select name="agama" required>
        <option value="">-- Pilih Agama --</option>
        <option>Islam</option>
        <option>Protestan</option>
        <option>Katolik</option>
        <option>Hindu</option>
        <option>Buddha</option>
        <option>Kong Hu Cu</option>
    </select>

    <br><br>

<label>NISN:</label>
<br>
<input type="text" name="nisn" required>

<br><br>

<label>Asal SMA/SMK/MA:</label>
<br>
<input type="text" name="asal_sekolah" required>

<br><br>

<label>Jurusan:</label>
<br>
<input type="text" name="jurusan_sekolah">

<br><br>

<label>Email Calon Mahasiswa:</label>
<br>
<input type="email" name="email" required>

<br><br>

<label>No. Telp/HP:</label>
<br>
<input type="text" name="no_hp" required>
<label>Password Mahasiswa</label>
<input type="password"
       name="password"
       placeholder="Buat password untuk login"
       required>

<h2>3. Alamat Tempat Tinggal</h2>

<label>Alamat:</label>
<br>
<textarea name="alamat" rows="4" cols="40" required></textarea>

<br><br>

<label>Kelurahan:</label>
<br>
<input type="text" name="kelurahan">

<br><br>

<label>RT / RW:</label>
<br>
<input type="text" name="rt_rw">

<br><br>

<label>Kecamatan:</label>
<br>
<input type="text" name="kecamatan">

<br><br>

<label>Kode Pos:</label>
<br>
<input type="text" name="kode_pos">

<h2>4. Biodata Orang Tua</h2>

<label>Nama Ayah:</label>
<br>
<input type="text" name="nama_ayah">

<br><br>

<label>Pekerjaan Ayah:</label>
<br>
<input type="text" name="pekerjaan_ayah">

<br><br>

<label>Nama Ibu:</label>
<br>
<input type="text" name="nama_ibu">

<br><br>

<label>Pekerjaan Ibu:</label>
<br>
<input type="text" name="pekerjaan_ibu">

<br><br>

<label>Alamat Orang Tua:</label>
<br>
<textarea name="alamat_orang_tua" rows="4" cols="40"></textarea>

<br><br>

<label>Suku:</label>
<br>
<input type="text" name="suku">

<h2>5. Informasi Pendaftaran</h2>

<label>Sumber Biaya:</label>
<br>

<select name="sumber_biaya">
    <option>Sendiri</option>
    <option>Orang Tua</option>
    <option>Wali</option>
    <option>Instansi</option>
</select>

<br><br>

<label>Sumber Informasi:</label>
<br>

<select name="sumber_informasi">
    <option>Teman</option>
    <option>Brosur</option>
    <option>Web</option>
    <option>Facebook</option>
    <option>Instagram</option>
    <option>TikTok</option>
    <option>WhatsApp</option>
    <option>Spanduk</option>
    <option>Radio</option>
    <option>Sosialisasi</option>
</select>

<br><br>

<label>Pas Foto 4 x 6:</label>
<br>
<input type="file" name="pas_foto" accept=".jpg,.jpeg,.png">

<br><br>

<button type="submit">
    Simpan Pendaftaran
</button>

</form>

    <br><br>

    <label>NISN:</label>
    <br>
    <input type="text" name="nisn">

    <br><br>

    <label>Email:</label>
    <br>
    <input type="email" name="email">

    <br><br>

    <label>No. HP:</label>
    <br>
    <input type="text" name="no_hp">

    <br><br>

    <h2>3. Alamat Tempat Tinggal</h2>

<label>Alamat Lengkap:</label>
<br>
<textarea name="alamat" rows="4" cols="40"></textarea>

<br><br>

<label>Kelurahan:</label>
<br>
<input type="text" name="kelurahan">

<br><br>

<label>RT / RW:</label>
<br>
<input type="text" name="rt_rw">

<br><br>

<label>Kecamatan:</label>
<br>
<input type="text" name="kecamatan">

<br><br>

<label>Kode Pos:</label>
<br>
<input type="text" name="kode_pos">

<h2>4. Biodata Orang Tua</h2>

<label>Nama Ayah:</label>
<br>
<input type="text" name="nama_ayah">

<br><br>

<label>Pekerjaan Ayah:</label>
<br>
<input type="text" name="pekerjaan_ayah">

<br><br>

<label>Nama Ibu:</label>
<br>
<input type="text" name="nama_ibu">

<br><br>

<label>Pekerjaan Ibu:</label>
<br>
<input type="text" name="pekerjaan_ibu">

<br><br>

<label>Alamat Orang Tua:</label>
<br>
<textarea name="alamat_orang_tua" rows="4" cols="40"></textarea>

<br><br>

<label>Suku:</label>
<br>
<input type="text" name="suku">

<h2>5. Informasi Pendaftaran</h2>

<label>Sumber Biaya:</label>
<br>

<select name="sumber_biaya">
    <option>Sendiri</option>
    <option>Orang Tua</option>
    <option>Wali</option>
    <option>Instansi</option>
</select>

<br><br>

<label>Sumber Informasi:</label>
<br>

<select name="sumber_informasi">
    <option>Teman</option>
    <option>Brosur</option>
    <option>Web</option>
    <option>Facebook</option>
    <option>Instagram</option>
    <option>TikTok</option>
    <option>WhatsApp</option>
    <option>Spanduk</option>
    <option>Radio</option>
    <option>Sosialisasi</option>
</select>

<br><br>

<label>Pas Foto 4 x 6:</label>
<br>
<input type="file" name="pas_foto" accept=".jpg,.jpeg,.png">

<br><br>


    <button type="submit">
        Simpan Pendaftaran
    </button>

</form>

</body>
</html>