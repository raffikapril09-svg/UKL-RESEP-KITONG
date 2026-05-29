<?php

session_start();

include 'config/koneksi.php';
include 'includes/auth.php';

cek_login();

$id_user = $_SESSION['id_user'];

$id_resep = $_GET['id'];

$cek = "SELECT * FROM favorit

        WHERE id_user='$id_user'

        AND id_resep='$id_resep'";

$result = mysqli_query($conn, $cek);

if(mysqli_num_rows($result) == 0) {

    $query = "INSERT INTO favorit
              (id_user, id_resep)

              VALUES

              ('$id_user', '$id_resep')";

    mysqli_query($conn, $query);
}

header("Location: favorit.php");
exit();

?>