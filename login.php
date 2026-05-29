<?php

session_start();

include 'config/koneksi.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE username='$username'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0) {

        $data = mysqli_fetch_assoc($result);

        if(password_verify($password, $data['password'])) {

            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];

            if($data['role'] == 'admin') {

                header("Location: admin/dashboard.php");

            } else {

                header("Location: home.php");
            }

            exit();

        } else {
            $error = "Password salah";
        }

    } else {
        $error = "Username tidak ditemukan";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Login</title>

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

            <button type="submit" class="btn-auth">
                Login
            </button>

        </form>

        <div class="auth-link">

            <a href="register.php">
                Register
            </a>

        </div>

    </div>

</div>

</body>
</html>