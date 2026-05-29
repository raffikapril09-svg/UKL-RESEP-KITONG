<?php

session_start();

include 'config/koneksi.php';
include 'includes/auth.php';

cek_login();

if(isset($_GET['kategori'])) {

    $id_kategori = $_GET['kategori'];

    $query = "SELECT resep.*, kategori.nama_kategori

              FROM resep

              JOIN kategori
              ON resep.id_kategori = kategori.id_kategori

              WHERE resep.id_kategori='$id_kategori'";
}

else if(isset($_GET['search'])) {

    $keyword = $_GET['search'];

    $query = "SELECT resep.*, kategori.nama_kategori

              FROM resep

              JOIN kategori
              ON resep.id_kategori = kategori.id_kategori

              WHERE nama_makanan LIKE '%$keyword%'";
}

else {

    $query = "SELECT resep.*, kategori.nama_kategori

              FROM resep

              JOIN kategori
              ON resep.id_kategori = kategori.id_kategori";
}

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Beli Resep</title>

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

<form method="GET">

    <div class="search-container">

        <input 
            type="text"
            name="search"
            placeholder="Search"
        >

        <button type="submit">
            cari
        </button>

        <select 
            onchange="location = this.value"
        >

            <option>
                Kategori
            </option>

            <option value="beli_resep.php?kategori=2">
                Makanan Berat
            </option>

            <option value="beli_resep.php?kategori=3">
                Makanan Ringan
            </option>

            <option value="beli_resep.php?kategori=4">
                Minuman
            </option>

        </select>

    </div>

</form>

<div class="resep-container">

<?php while($data = mysqli_fetch_assoc($result)) { ?>

    <div class="resep-card">

        <img src="uploads/<?php echo $data['gambar']; ?>">

        <h2>
            <?php echo $data['nama_makanan']; ?>
        </h2>

        <p class="card-deskripsi">
            <?php echo substr($data['deskripsi'], 0, 50); ?>...
        </p>

        <a 
            href="detail_resep.php?id=<?php echo $data['id_resep']; ?>"
            class="btn-card"
        >
            Detail
        </a>

    </div>

<?php } ?>

</div>

</body>
</html>