<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN||H1D023014</title>
</head>
<body>
    <?php
    session_start();

    // Inisialisasi array 'users' di sesi jika belum ada
    if (!isset($_SESSION['users'])) {
        $_SESSION['users'] = [];
    }

    // Variabel untuk menyimpan pesan berhasil
    $username_message = '';
    $password_message = '';

    // Proses penyimpanan username sementara
    if (isset($_POST['submitname'])) {
        $username = $_POST['username'];
        $_SESSION['temp_username'] = $username; // Simpan username sementara
        $username_message = "Username <strong>$username</strong> berhasil ditambahkan!";
    }

    // Proses penyimpanan password untuk username sementara
    if (isset($_POST['submitpw']) && isset($_SESSION['temp_username'])) {
        $password = $_POST['password'];
        $username = $_SESSION['temp_username'];
        
        // Tambahkan username dan password ke array 'users' di sesi
        $_SESSION['users'][] = [
            'username' => $username,
            'password' => $password
        ];

        // Hapus username sementara dari sesi
        unset($_SESSION['temp_username']);
        $password_message = "Password untuk <strong>$username</strong> berhasil ditambahkan!";
    }
    ?>

    <!-- Form untuk menambahkan username -->
    <h1>Tambahkan Username!</h1>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <button type="submit" name="submitname">Tambah Username</button>
    </form>
    <?php if ($username_message): ?>
        <p><?php echo $username_message; ?></p>
    <?php endif; ?>

    <!-- Form untuk menambahkan password -->
    <h1>Tambahkan Password!</h1>
    <form method="POST">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="submitpw">Tambah Password</button>
    </form>
    <?php if ($password_message): ?>
        <p><?php echo $password_message; ?></p>
    <?php endif; ?>

    <!-- Form login dengan tabel -->
    <h1>Silakan Login!</h1>
    <form method="POST">
        <table>
            <tr>
                <td><label>Username</label></td>
                <td><input type="text" name="login_username" autocomplete="off" required></td>
            </tr>
            <tr>
                <td><label>Password</label></td>
                <td><input type="password" name="login_password" autocomplete="off" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="login">Login</button>
                </td>
            </tr>
        </table>
    </form>

    <?php
    // Proses login
    if (isset($_POST['login'])) {
        $login_username = $_POST['login_username'];
        $login_password = $_POST['login_password'];

        $is_authenticated = false;

        // Cek apakah username dan password cocok dengan data di sesi
        foreach ($_SESSION['users'] as $user) {
            if ($user['username'] === $login_username && $user['password'] === $login_password) {
                $is_authenticated = true;
                $_SESSION['loggedin'] = true;
                header("Location: index.php");
                exit;
            }
        }

        // Pesan jika login gagal
        if (!$is_authenticated) {
            echo "<p>Login gagal. Username atau password salah.</p>";
        }
    }
    ?>
</body>
</html>
