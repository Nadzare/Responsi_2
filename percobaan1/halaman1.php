<?php
session_start();
$_SESSION['username'] = "user1";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Percobaan 1</title>
</head>
<body>
    <h1>Kirim Data Session ke Halaman 2</h1>
    <?php
    echo "<h2>Username session di halaman 1: " . $_SESSION['username'] . "</h2>";
    echo "<br><br>";
    ?>
    <a href="halaman2.php"> ke Halaman 2</a>
</body>
</html>