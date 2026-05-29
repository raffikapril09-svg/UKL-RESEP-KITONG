<?php

session_start();

include '../config/koneksi.php';
include '../includes/auth.php';

cek_login();
cek_admin();

$id = $_GET['id'];

$query = "SELECT * FROM resep WHERE id_resep='$id'";

$result = mysqli_query($conn, $query);

$data = mysqli_fetch_assoc($result);

$queryKategori = "SELECT * FROM kategori";

$resultKategori = mysqli_query($conn, $queryKategori);

if(isset($_POST['update'])){

    $nama_makanan = $_POST['nama_makanan'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $id_kategori = $_POST['id_kategori'];
    $resep_lengkap = $_POST['resep_lengkap'];
    $cara_memasak = $_POST['cara_memasak'];
    $link_video = $_POST['link_video'];
    $rekomendasi_beli = $_POST['rekomendasi_beli'];

    if($_FILES['gambar']['name'] != ""){

        $gambar = $_FILES['gambar']['name'];

        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "../uploads/" . $gambar);

    } else {

        $gambar = $data['gambar'];
    }

    $update = "UPDATE resep SET

    nama_makanan='$nama_makanan',
    deskripsi='$deskripsi',
    harga='$harga',
    gambar='$gambar',
    resep_lengkap='$resep_lengkap',
    cara_memasak='$cara_memasak',

    link_video='$link_video',
    rekomendasi_beli='$rekomendasi_beli',

    id_kategori='$id_kategori'

    WHERE id_resep='$id'
    ";

    $resultUpdate = mysqli_query($conn, $update);

    if($resultUpdate){

        header("Location: dashboard.php");
        exit();

    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Resep</title>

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

<div class="form-admin-container">

<form 
    method="POST"
    enctype="multipart/form-data"
    class="form-admin"
>

    <input 
        type="text"
        name="nama_makanan"
        value="<?php echo $data['nama_makanan']; ?>"
        required
    >

    <textarea 
        name="deskripsi"
        required
    ><?php echo $data['deskripsi']; ?></textarea>

    <input 
        type="number"
        name="harga"
        value="<?php echo $data['harga']; ?>"
        required
    >

    <select name="id_kategori">

        <?php while($kategori = mysqli_fetch_assoc($resultKategori)) { ?>

            <option 

                value="<?php echo $kategori['id_kategori']; ?>"

                <?php 
                
                if($kategori['id_kategori'] == $data['id_kategori']){

                    echo "selected";

                }

                ?>
                >

                <?php echo $kategori['nama_kategori']; ?>

            </option>

        <?php } ?>

    </select>

    <input type="file" name="gambar">

    <br>

    <img 
        src="../uploads/<?php echo $data['gambar']; ?>"
        width="200"
        style="border-radius:15px;"
    >

    <br><br>

    <div class="form-flex">

        <textarea 
            name="resep_lengkap"
            placeholder="Resep Lengkap"
        ><?php echo $data['resep_lengkap']; ?></textarea>

        <textarea 
            name="cara_memasak"
            placeholder="Cara Memasak"
        ><?php echo $data['cara_memasak']; ?></textarea>

    </div>
    
    <label>Link Video YouTube</label><br>

        <input 
            type="text"
            name="link_video"
            value="<?php echo $data['link_video']; ?>"
        ><br><br>

    <label>Rekomendasi Tempat Beli</label><br>

    <textarea 
        name="rekomendasi_beli"
    ><?php echo $data['rekomendasi_beli']; ?></textarea><br><br>

    <button type="submit" name="update">

        Save

    </button>

</form>

</div>

</body>
</html>