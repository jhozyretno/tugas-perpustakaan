<?php

require_once "koneksi.php";

// mengambil id dari url
$id = $_GET['id'];

// mengambil data anggota berdasarkan id
$sql = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// memeriksa apakah data ditemukan
if (mysqli_num_rows($result) == 0) {
    die("Data anggota tidak ditemukan.");
}

// merubah result menjadi array asosiatif
$data = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Anggota</title>
</head>
<body>
    <h2>Edit Data Anggota</h2>

    <form action="proses_anggota.php" method="post">
        <input type="hidden" name="id"
        value="<?= $data['id']; ?>">

        <label>Nomor Anggota</label></br>
        <input type="text" name="no_anggota"
        value="<?= htmlspecialchars($data['no_anggota']); ?>"
        maxlength="15" required><br>

        <label>Nama Lengkap</label></br>
        <input type="text" name="nama_lengkap"
        value="<?= htmlspecialchars($data['nama_lengkap']); ?>"
        maxlength="100" required><br>

        <label>Email</label></br>
        <input type="text" name="email"
        value="<?= htmlspecialchars($data['email']); ?>"
        maxlength="100" required><br>

        <label>No HP</label></br>
        <input type="text" name="no_hp"
        value="<?= htmlspecialchars($data['no_hp']); ?>"
        maxlength="15" required><br>

        <label>Jenis Anggota</label></br>
        <input type="text" name="jenis_anggota" required>
            <option value="Mahasiswa"
            <?=  $data['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>
            Mahasiswa</option>

            <option value="Dosen"
            <?=  $data['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>
            Dosen</option>

            <option value="Tenaga Kependidikan"
            <?=  $data['jenis_anggota'] == "Tenaga Kependidikan" ? "selected" : ""; ?>>
            Tenaga Kependidikan</option>

        <label>Alamat</label></br>
        <textarea name="alamat" rows="4" cols="40"
        required><?= htmlspecialchars($data['alamat']); ?></textarea><br><br>

        <button type="submit" name="update">Update Data</button>

        <a href="data_anggota.php">Kembali</a>
    </form>
</body>
</html>