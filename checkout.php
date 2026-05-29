<?php

session_start();

include 'config/koneksi.php';
include 'includes/auth.php';

cek_login();

$id_user = $_SESSION['id_user'];

$query = "SELECT * FROM keranjang 
          WHERE id_user='$id_user'";

$result = mysqli_query($conn, $query);

while($data = mysqli_fetch_assoc($result)) {

    $id_resep = $data['id_resep'];

    $insert = "INSERT INTO pembelian
               (id_user, id_resep, tanggal_pembelian)

               VALUES

               ('$id_user', '$id_resep', NOW())";

    mysqli_query($conn, $insert);
}

$hapus = "DELETE FROM keranjang 
          WHERE id_user='$id_user'";

mysqli_query($conn, $hapus);

header("Location: riwayat.php");
exit();

?>