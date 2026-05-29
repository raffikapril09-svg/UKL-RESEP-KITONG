<?php

session_start();

include 'config/koneksi.php';
include 'includes/auth.php';

cek_login();

$id_user = $_SESSION['id_user'];

$success = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($password != ""){

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "UPDATE user

                  SET
                  username='$username',
                  password='$password_hash'

                  WHERE id_user='$id_user'";

    }

    else{

        $query = "UPDATE user

                  SET
                  username='$username'

                  WHERE id_user='$id_user'";
    }

    $result = mysqli_query($conn, $query);

    if($result){

        $_SESSION['username'] = $username;

        $success = "Profile berhasil diupdate";
    }
}

$queryUser = "SELECT * FROM user
              WHERE id_user='$id_user'";

$resultUser = mysqli_query($conn, $queryUser);

$data = mysqli_fetch_assoc($resultUser);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Profile</title>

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

        <?php if($success != "") { ?>

            <div class="success">
                <?php echo $success; ?>
            </div>

        <?php } ?>

        <form method="POST">

            <label>Username Baru</label>

            <input 
                type="text"
                name="username"
                value="<?php echo $data['username']; ?>"
                class="profile-form"
            >

            <label>Password Baru</label>

            <input 
                type="password"
                name="password"
                placeholder="Password"
                class="profile-form"
            >

            <button type="submit" class="btn-save">
                Save Profile
            </button>

        </form>

    </div>

</div>

</body>
</html>