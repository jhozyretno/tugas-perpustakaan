<?php
$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran Anggota Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: purple; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="number"], input[type="email"], 
            select, textarea { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .sukses { background: #e6f4ea; border-left:5px solid #2e7d32; 
                padding: 10px; width: 320px; }
    </style>
</head>
<body>
    <h1>Form Pendaftaran Anggota Perpustakaan</h1>

    <a href="data_anggota.php">Daftar Anggota</a>
    
    <?php if ($status === "sukses") { ?>
        <p class="sukses">Data mahasiswa berhasil disimpan.</p>
    <?php } ?>

    <form action="proses_anggota.php" method="POST">
        <label for="no_anggota">Nomor Anggota</label>
        <input type="text" id="no_anggota" name="no_anggota">

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap">

        <label for="email">Email</label>
        <input type="email" id="email" name="email">

        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp">

        <label for="jenis_anggota">Jenis Anggota</label>
        <select id="jenis_anggota" name="jenis_anggota">
            <option value="">Pilih Jenis Anggota</option>
            <option value="Mahasiswa">Mahasiswa</option>
            <option value="Dosen">Dosen</option>
            <option value="Tenaga Kependidikan">Tenaga Kependidikan</option>
        </select>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4"></textarea></textarea><br>

        <button type="submit" name="submit">Daftar</button>
    </form>
</body>
</html>