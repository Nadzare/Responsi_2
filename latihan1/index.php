<?php
session_start();

if (!isset($_SESSION['nama']) || !isset($_SESSION['password'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Percobaan 1</title>
</head>
<body>
    <?php
    echo"<h1>Hallo " . $_SESSION['nama'] . "</h1>";?>
    <h3>Selamat Datang Di Halaman Latihan Belajar Session dan User Authenthication!</h3>

    <?php
    echo "Password anda adalah " . $_SESSION['password'] . " <br>";
    ?>
    <br>
    <a href="logout.php">Logout</a>
    </body>
</html>