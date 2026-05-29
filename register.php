<?php

include 'config/koneksi.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if($password != $konfirmasi) {

        $error = "Konfirmasi password tidak cocok";

    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $role = "user";

        $query = "INSERT INTO user
                  (username, password, role)

                  VALUES

                  ('$username', '$hash', '$role')";

        $result = mysqli_query($conn, $query);

        if($result) {

            $success = "Register berhasil";

        } else {

            $error = "Register gagal";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Register</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="auth-container">

    <div class="auth-box">

        <div class="logo">

            <img src="assets\css\img\download (1).png">

        </div>

        <?php if($error != "") { ?>

            <div class="error">
                <?php echo $error; ?>
            </div>

        <?php } ?>

        <?php if($success != "") { ?>

            <div class="success">
                <?php echo $success; ?>
            </div>

        <?php } ?>

        <form method="POST">

            <div class="form-group">

                <label>Username</label>

                <input 
                    type="text" 
                    name="username"
                    required
                >

            </div>

            <div class="form-group">

                <label>Password</label>

                <input 
                    type="password" 
                    name="password"
                    required
                >

            </div>

            <div class="form-group">

                <label>Konfirmasi Password</label>

                <input 
                    type="password" 
                    name="konfirmasi"
                    required
                >

            </div>

            <button type="submit" class="btn-auth">
                Register
            </button>

        </form>

        <div class="auth-link">

            <a href="login.php">
                Sudah punya akun?
            </a>

        </div>

    </div>

</div>

</body>
</html>