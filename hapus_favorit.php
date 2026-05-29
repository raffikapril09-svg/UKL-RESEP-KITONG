<?php

session_start();

include 'config/koneksi.php';
include 'includes/auth.php';

cek_login();

$id_user = $_SESSION['id_user'];
$id_resep = $_GET['id'];

$query = "DELETE FROM favorit

        WHERE id_user='$id_user'
        AND id_resep='$id_resep'
        
        ";

$result = mysqli_query($conn, $query);

if($result){

    header("Location: favorit.php");
    exit();

}
?>