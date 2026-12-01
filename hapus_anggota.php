<?php

require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: data.php");
    $id = (int) $_POST["id"];
    exit;
}    

// mengambil id anggota
$id = $_POST["id"];
echo $id;

// memeriksa id
/* if (!isset($id) || !ctype_digit((string) $id)) {
    die("ID anggota tidak valid.");
}*/

// membuat query delete
$sql = "Delete FROM anggota WHERE id = ?";
// menyiapkan prepared statement
$stmt = mysqli_prepare($koneksi, $sql);
// mengikat parameter
mysqli_stmt_bind_param($stmt, "i", $id);

// menjalankan query delete
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data_anggota.php");
    exit;
} else {
    die ("Gagal menghapus data: " . mysqli_stmt_error($stmt));
}