<?php

session_start();

include '../config/koneksi.php';
include '../includes/auth.php';

cek_admin();

$id = $_GET['id'];

$query = "SELECT * FROM resep WHERE id_resep='$id'";

$result = mysqli_query($conn, $query);

$data = mysqli_fetch_assoc($result);

$gambar = $data['gambar'];

unlink("../uploads/" . $gambar);

mysqli_query($conn, "DELETE FROM pembelian WHERE id_resep='$id'");

mysqli_query($conn, "DELETE FROM keranjang WHERE id_resep='$id'");

$hapus = "DELETE FROM resep WHERE id_resep='$id'";

mysqli_query($conn, $hapus);

header("Location: dashboard.php");
exit();

?>