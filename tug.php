<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN - H1D023083</title>
</head>
<body>
    <h1>Tambahkan Username!</h1>
    <form method="POST">
        <input type="text" name="username" id="username" required><br>
        <button type="submit" name="submitname">Tambah Username</button>
    </form>

    <?php
    session_start();

    // Inisialisasi array 'users' di sesi jika belum ada
    if (!isset($_SESSION['users'])) {
        $_SESSION['users'] = [];
    }

    // Menyimpan username sementara
    if (isset($_POST['submitname'])) {
        $username = $_POST['username'];
        echo "<p>Username <strong>$username</strong> berhasil ditambahkan.</p>";
    ?>

    <!-- Form untuk memasukkan password -->
    <h1>Tambahkan Password</h1>
    <form method="POST">
        <input type="password" name="password" id="password" required><br>
        <button type="submit" name="submitpw">Tambah Password</button>
    </form>

    <?php
        // Menyimpan username sementara di sesi
        $_SESSION['temp_username'] = $username;
    }

    // Menyimpan username dan password ke dalam sesi 'users'
    if (isset($_POST['submitpw']) && isset($_SESSION['temp_username'])) {
        $password = $_POST['password'];
        $username = $_SESSION['temp_username'];

        echo "<p>Password untuk <strong>$username</strong> berhasil ditambahkan.</p>";

        // Menambahkan username dan password ke array 'users' di sesi
        array_push($_SESSION['users'], [
            'username' => $username,
            'password' => $password
        ]);

        // Menghapus username sementara dari sesi
        unset($_SESSION['temp_username']);
    }
    ?>

    <!-- Form login -->
    <h1>Silahkan Login</h1>
    <form method="POST">
        <input type="text" name="login_username" placeholder="Username" required><br>
        <input type="password" name="login_password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>

    <?php
    // Proses login
    if (isset($_POST['login'])) {
        $login_username = $_POST['login_username'];
        $login_password = $_POST['login_password'];

        $is_authenticated = false;

        // Mengecek apakah username dan password cocok dengan data di sesi
        foreach ($_SESSION['users'] as $user) {
            if ($user['username'] === $login_username && $user['password'] === $login_password) {
                $is_authenticated = true;
                break;
            }
        }

        // Menampilkan pesan hasil login
        if ($is_authenticated) {
            echo "<p>Login berhasil! Selamat datang, <strong>$login_username</strong>.</p>";
        } else {
            echo "<p>Login gagal. Username atau password salah.</p>";
        }
    }
    ?>

</body>
</html>
