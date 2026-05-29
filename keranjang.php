<?php

session_start();

include 'config/koneksi.php';
include 'includes/auth.php';

cek_login();

$id_user = $_SESSION['id_user'];

$query = "SELECT keranjang.*, resep.nama_makanan,
          resep.gambar, resep.harga

          FROM keranjang

          JOIN resep
          ON keranjang.id_resep = resep.id_resep

          WHERE keranjang.id_user='$id_user'";

$result = mysqli_query($conn, $query);

$total = 0;

?>

<!DOCTYPE html>
<html>
<head>

    <title>Keranjang</title>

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
        <a href="keranjang.php" class="active">Keranjang</a>
        <a href="beli_resep.php">Resep</a>
        <a href="riwayat.php">Riwayat</a>
        <a href="profile.php">Profile</a>

    </div>

</div>

<div class="page-title">

    <h1>Keranjang Saya</h1>

</div>

<div class="keranjang-container">

<?php while($data = mysqli_fetch_assoc($result)) { 

    $subtotal = $data['harga'] * $data['jumlah'];

    $total += $subtotal;

?>

    <div class="keranjang-card">

        <img src="uploads/<?php echo $data['gambar']; ?>">

        <div class="keranjang-info">

            <h2>
                <?php echo $data['nama_makanan']; ?>
            </h2>

            <p>
                Harga:
                Rp <?php echo number_format($data['harga'],0,',','.'); ?>
            </p>

            <p>
                Jumlah:
                <?php echo $data['jumlah']; ?>
            </p>

            <p>
                Subtotal:
                Rp <?php echo number_format($subtotal,0,',','.'); ?>
            </p>

        </div>

    </div>

<?php } ?>

</div>

<div class="total-box">

    <h2>
        Total:
        Rp <?php echo number_format($total,0,',','.'); ?>
    </h2>

    <a href="checkout.php" class="btn-checkout">
        Checkout
    </a>

</div>

</body>
</html>