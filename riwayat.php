<?php

session_start();

include 'config/koneksi.php';
include 'includes/auth.php';

cek_login();

$id_user = $_SESSION['id_user'];

$query = "SELECT pembelian.*, resep.nama_makanan,
          resep.gambar, resep.harga

          FROM pembelian

          JOIN resep
          ON pembelian.id_resep = resep.id_resep

          WHERE pembelian.id_user='$id_user'

          ORDER BY pembelian.tanggal_pembelian DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Riwayat Pembelian</title>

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
        <a href="riwayat.php" class="active">Riwayat</a>
        <a href="profile.php">Profile</a>

    </div>

</div>

<div class="riwayat-container">

<?php while($data = mysqli_fetch_assoc($result)) { ?>

    <div class="riwayat-card">

        <img 
            src="uploads/<?php echo $data['gambar']; ?>"
        >

        <div class="riwayat-content">

            <h1>
                <?php echo $data['nama_makanan']; ?>
            </h1>

            <p>
                Harga :
                Rp <?php echo number_format($data['harga'],0,',','.'); ?>
            </p>

            <a 
                href="resep_lengkap.php?id=<?php echo $data['id_resep']; ?>"
                class="btn-riwayat"
            >
                Lihat resep lengkap
            </a>

        </div>

    </div>

<?php } ?>

</div>

</body>
</html>