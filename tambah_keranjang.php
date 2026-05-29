<?php

session_start();

include 'config/koneksi.php';
include 'includes/auth.php';

cek_login();

$id_user = $_SESSION['id_user'];

$id_resep = $_GET['id'];

$cek = "SELECT * FROM keranjang 
        WHERE id_user='$id_user'
        AND id_resep='$id_resep'";

$result_cek = mysqli_query($conn, $cek);

if (mysqli_num_rows($result_cek) > 0) {

    $query = "UPDATE keranjang
              SET jumlah = jumlah + 1

              WHERE id_user='$id_user'
              AND id_resep='$id_resep'";

} else {

    $query = "INSERT INTO keranjang
              (id_user, id_resep, jumlah)

              VALUES

              ('$id_user', '$id_resep', '1')";
}

mysqli_query($conn, $query);

header("Location: keranjang.php");
exit();

?>