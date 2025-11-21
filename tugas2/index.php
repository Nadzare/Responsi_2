<?php
session_start();

$username = $_SESSION['username'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
</head>
<body>
    <h1>Halaman Index</h1>
    <p>Selamat datang <b><?php echo $username; ?></b>, Anda berhasil login!</p>

    <div id="countdown">

    </div>
</body>
<script>
    let count = 10;

    function updateCountdown() {
        const countdown =document.getElementById("countdown");
        countdown.textContent = count;
        count--;

        if (count < 0) {
            window.location.href = "login.php";
        }
    }

    setInterval(updateCountdown, 1000);

</script>
</html>