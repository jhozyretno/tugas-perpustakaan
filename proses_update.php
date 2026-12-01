<?php

require_once "koneksi.php";

// form dikirim melalui tombol update
if (isset($_POST["update"])) {
    $id            = $_POST["id"];
    $no_anggota    = $_POST["no_anggota"];
    $nama_lengkap  = $_POST["nama_lengkap"];
    $email         = $_POST["email"];
    $no_hp         = $_POST["no_hp"];
    $jenis_anggota = $_POST["jenis_anggota"];
    $alamat        = $_POST["alamat"];

    // query update data
    $sql = "UPDATE anggota SET no_anggota = ?, nama_lengkap = ?, email = ?, 
                no_hp = ?, jenis_anggota = ?, alamat = ? WHERE id = ?";

    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param($stmt, "ssssssi", $no_anggota, $nama_lengkap,
        $email, $no_hp, $jenis_anggota, $alamat, $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: data_anggota.php");
        exit;
    } else {
        die("Gagal memperbarui data: " . mysqli_stmt_error($stmt));
    }
}