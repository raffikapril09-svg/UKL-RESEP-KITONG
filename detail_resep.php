<?php

session_start();

include 'config/koneksi.php';
include 'includes/auth.php';

cek_login();

$id_resep = $_GET['id'];

$query = "SELECT resep.*, kategori.nama_kategori

          FROM resep

          JOIN kategori
          ON resep.id_kategori = kategori.id_kategori

          WHERE resep.id_resep='$id_resep'";

$result = mysqli_query($conn, $query);

$data = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Detail Resep</title>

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
        <a href="beli_resep.php" class="active">Resep</a>
        <a href="riwayat.php">Riwayat</a>
        <a href="profile.php">Profile</a>

    </div>

</div>

<div class="detail-container">

    <div class="detail-image">

        <img src="uploads/<?php echo $data['gambar']; ?>">

    </div>

    <div class="detail-content">

        <h1>
            <?php echo $data['nama_makanan']; ?>
        </h1>

        <p class="kategori-detail">

            <?php echo $data['nama_kategori']; ?>

        </p>

        <p class="harga-detail">

            Rp <?php echo number_format($data['harga'],0,',','.'); ?>

        </p>

        <div class="deskripsi-box">

            <h3>Deskripsi</h3>

            <p>
                <?php echo $data['deskripsi']; ?>
            </p>

        </div>

        <div class="detail-button">

            <a 
                href="tambah_keranjang.php?id=<?php echo $data['id_resep']; ?>"
                class="btn-detail"
            >
                + Keranjang
            </a>

            <a 
                href="tambah_favorit.php?id=<?php echo $data['id_resep']; ?>"
                class="btn-favorit"
            >
                ❤ Favorit
            </a>

        </div>

    </div>

</div>

</body>
</html>