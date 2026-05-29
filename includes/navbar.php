<?php

if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {

?>

    <a href="dashboard.php">
        Dashboard
    </a>

    |

    <a href="tambah_resep.php">
        Tambah Resep
    </a>

    |

    <a href="dashboard.php">
        Daftar Resep
    </a>

    |

    <a href="../logout.php">
        Logout
    </a>

<?php

} else {

?>

    <a href="home.php">Home</a>

    <a href="beli_resep.php">Beli Resep</a>

    <a href="keranjang.php">Keranjang</a>

    <a href="riwayat.php">Riwayat</a>

    <a href="profile.php">Profile</a>

    <a href="logout.php">Logout</a>

<?php } ?>