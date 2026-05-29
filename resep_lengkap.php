<?php

session_start();

include 'config/koneksi.php';
include 'includes/auth.php';

cek_login();

$id_user = $_SESSION['id_user'];

$id_resep = $_GET['id'];

$cek = "SELECT * FROM pembelian

        WHERE id_user='$id_user'
        AND id_resep='$id_resep'";

$result_cek = mysqli_query($conn, $cek);

if(mysqli_num_rows($result_cek) == 0){

    echo "Kamu belum membeli resep ini";
    exit();
}

$query = "SELECT * FROM resep
          WHERE id_resep='$id_resep'";

$result = mysqli_query($conn, $query);

$data = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Resep Lengkap</title>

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

<div class="resep-full-container">

    <img 
        src="uploads/<?php echo $data['gambar']; ?>"
        class="resep-full-img"
    >

    <h1>
        <?php echo $data['nama_makanan']; ?>
    </h1>

    <div class="resep-box">

        <h2>Resep Lengkap</h2>

        <p>
            <?php echo nl2br($data['resep_lengkap']); ?>
        </p>

    </div>

    <div class="resep-box">

        <h2>Cara Memasak</h2>

        <p>
            <?php echo nl2br($data['cara_memasak']); ?>
        </p>

    </div>

    <div class="resep-box">

        <h2>Video Tutorial</h2>

        <a 
            href="<?php echo $data['link_video']; ?>"
            target="_blank"
            class="btn-detail"
        >
            Tonton Video YouTube
        </a>

    </div>

    <div class="resep-box">

        <h2>Rekomendasi Tempat Beli</h2>

        <p>
        <?php echo $data['rekomendasi_beli']; ?>
        </p>

    </div>

</div>

</body>
</html>