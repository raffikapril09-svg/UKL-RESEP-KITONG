<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function cek_login() {

    if (!isset($_SESSION['id_user'])) {

        header("Location: login.php");
        exit();
    }
}

function cek_admin() {

    if ($_SESSION['role'] != 'admin') {

        echo "Akses ditolak";
        exit();
    }
}

?>