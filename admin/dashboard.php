<?php

session_start();

include '../config/koneksi.php';
include '../includes/auth.php';

cek_login();
cek_admin();

$query = "SELECT * FROM resep";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Daftar Produk</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>


<div class="navbar-admin">

    <div class="logo-navbar">

        <img src="../assets/css/img/download (1).png">

        <h1>Resep Kitong</h1>

    </div>

    <div class="nav-admin">

        <a href="dashboard.php" class="active">Resep</a>
        <a href="tambah_resep.php">Tambah</a>
        <a href="../logout.php">Log out</a>

    </div>

</div>

<div class="admin-container">

<?php while($data = mysqli_fetch_assoc($result)) { ?>

    <div class="admin-card">

        <img 
            src="../uploads/<?php echo $data['gambar']; ?>"
            class="admin-img"
        >

        <div class="admin-info">

            <h2>
                <?php echo $data['nama_makanan']; ?>
            </h2>

            <p>
                Harga :
                Rp <?php echo number_format($data['harga']); ?>
            </p>

            <div class="admin-btn">

                <a href="edit_resep.php?id=<?php echo $data['id_resep']; ?>">
                    Edit
                </a>

                <a href="hapus_resep.php?id=<?php echo $data['id_resep']; ?>">
                    Delete
                </a>

            </div>

        </div>

    </div>

<?php } ?>

</div>

</body>
</html>