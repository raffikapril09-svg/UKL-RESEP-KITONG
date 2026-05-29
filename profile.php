<?php

session_start();

include 'config/koneksi.php';
include 'includes/auth.php';

cek_login();

$username = $_SESSION['username'];

?>

<!DOCTYPE html>
<html>
<head>

    <title>Profile</title>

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

<div class="profile-container">

    <div class="profile-box">

        <div class="profile-logo">

            <img src="assets\css\img\download (1).png">

        </div>

        <div class="profile-input">

            <?php echo $username; ?>

        </div>

        <a href="favorit.php" class="btn-profile">
            Favorit
        </a>

        <a href="edit_profile.php" class="btn-profile">
            Edit Profile
        </a>

        <a href="logout.php" class="btn-logout">
            Log out
        </a>

    </div>

</div>

</body>
</html>