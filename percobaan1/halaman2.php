<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Percobaan 1</title>
</head>
<body>
    <h1>Hasil Kiriman Session pada Halaman 1</h1>
    <?php
    echo "<h2>Username session di halaman 2: " . $_SESSION['username'] . "</h2>";
    echo "<br><br>";
    ?>
    <a href="halaman1.php"> ke Halaman 1</a>
</body>
</html>