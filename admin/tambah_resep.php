<?php

session_start();

include '../config/koneksi.php';
include '../includes/auth.php';

cek_login();
cek_admin();

$success = "";

$queryKategori = "SELECT * FROM kategori";
$resultKategori = mysqli_query($conn, $queryKategori);

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nama = $_POST['nama_makanan'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $kategori = $_POST['id_kategori'];
    $resep = $_POST['resep_lengkap'];
    $cara = $_POST['cara_memasak'];

    $link_video = $_POST['link_video'];
    $rekomendasi_beli = $_POST['rekomendasi_beli'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/" . $gambar);

    $id_admin = $_SESSION['id_user'];

    $query = "INSERT INTO resep

    VALUES(

    NULL,
    '$nama',
    '$deskripsi',
    '$harga',
    '$gambar',
    '$resep',
    '$cara',
    '$link_video',
    '$rekomendasi_beli',
    '$kategori',
    '$id_admin'
    )";

    $result = mysqli_query($conn, $query);

    if($result){
        $success = "Produk berhasil ditambah";
    }

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Tambah Produk</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<div class="navbar-admin">

    <div class="logo-navbar">

        <img src="../assets/css/img/download (1).png">

        <h1>Resep Kitong</h1>

    </div>

    <div class="nav-admin">

        <a href="dashboard.php">Resep</a>
        <a href="tambah_resep.php" class="active">Tambah</a>
        <a href="../logout.php">Log out</a>

    </div>

</div>

<div class="form-admin-container">

<form method="POST" enctype="multipart/form-data" class="form-admin">

    <input type="text" name="nama_makanan" placeholder="Nama Makanan">

    <textarea name="deskripsi" placeholder="Deskripsi"></textarea>

    <input type="number" name="harga" placeholder="Harga">

    <select name="id_kategori">

        <?php while($kategori = mysqli_fetch_assoc($resultKategori)) { ?>

            <option value="<?php echo $kategori['id_kategori']; ?>">

                <?php echo $kategori['nama_kategori']; ?>

            </option>

        <?php } ?>

    </select>

    <input type="file" name="gambar">

    <div class="form-flex">

        <textarea 
            name="resep_lengkap"
            placeholder="Resep Lengkap"
        ></textarea>

        <textarea 
            name="cara_memasak"
            placeholder="Cara Memasak"
        ></textarea>

    </div>

    <label>Link Video YouTube</label><br>

        <input 
            type="text" 
            name="link_video"
            placeholder="Masukkan link YouTube"
        ><br><br>

    <label>Rekomendasi Tempat Beli</label><br>

        <textarea 
            name="rekomendasi_beli"
            placeholder="Contoh: Bisa dibeli di Warung Bu Tini"
        ></textarea><br><br>

    <button type="submit">
        Save
    </button>

</form>

</div>

</body>
</html>