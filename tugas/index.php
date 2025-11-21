<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INDEX||H1D023014</title>
    <script>
        // Hitungan mundur 10 detik
        let countdown = 10;

        function updateCountdown() {
            const countdownElement = document.getElementById('countdown');
            countdownElement.textContent = countdown;
            
            if (countdown > 0) {
                countdown--;
            } else {
                window.location.href = "login.php"; // Redirect ke halaman login
            }
        }

        // Memperbarui countdown setiap detik
        setInterval(updateCountdown, 1000);
    </script>
</head>
<body>
    <?php
    session_start();

    // Jika pengguna belum login, arahkan ke halaman login
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        header("Location: login.php");
        exit;
    }

    // Ambil nama pengguna dari sesi
    $username = '';
    foreach ($_SESSION['users'] as $user) {
        if (isset($user['username'])) {
            $username = $user['username'];
            break;
        }
    }

    // Tampilkan judul, pesan sambutan, dan countdown
    echo "<h1>Halaman Index</h1>";
    echo "<p>Selamat datang <strong>$username</strong>, Anda berhasil login!</p>";
    echo "<p><span id='countdown'>10</span></p>";
    
    // Mengakhiri sesi login untuk logout otomatis
    session_unset();
    session_destroy();
    ?>
</body>
</html>
