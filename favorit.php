<?php

session_start();

include 'config/koneksi.php';
include 'includes/auth.php';

cek_login();

$id_user = $_SESSION['id_user'];

$query = "SELECT favorit.*, resep.*

          FROM favorit

          JOIN resep
          ON favorit.id_resep = resep.id_resep

          WHERE favorit.id_user='$id_user'";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Favorit</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="navbar">

    <div class="logo-navbar">

        <img src="assets\css\img\download (1).png">

        <h1>Resep Kitong</h1>

    </div>

    <div class="nav-menu">

        <a href="home.php">Home</a>
        <a href="keranjang.php">Keranjang</a>
        <a href="beli_resep.php">Resep</a>
        <a href="riwayat.php">Riwayat</a>
        <a href="profile.php" class="active">Profile</a>

    </div>

</div>

<div class="favorit-container">

    <?php while($data = mysqli_fetch_assoc($result)) { ?>

        <div class="favorit-card">

            <img 
                src="uploads/<?php echo $data['gambar']; ?>"
                class="favorit-img"
            >

            <h2>
                <?php echo $data['nama_makanan']; ?>
            </h2>

            <div class="action-buttons">

            <a 
                href="detail_resep.php?id=<?php echo $data['id_resep']; ?>"
                class="btn-favorit"
            >
                Detail
            </a>

            <a 
                href="hapus_favorit.php?id=<?php echo $data['id_resep']; ?>"
                class="btn-remove"
            >
                Remove
            </a>

            </div>
        </div>

    <?php } ?>

</div>

</body>
</html>