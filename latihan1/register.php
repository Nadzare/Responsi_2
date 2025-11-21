<?php
session_start();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'koneksi.php';
    
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    
    $check = "SELECT * FROM user WHERE username='$username'";
    $result = mysqli_query($koneksi, $check);
    
    if (mysqli_num_rows($result) > 0) {
        $error = "Username sudah terdaftar!";
    } else {
        $query = "INSERT INTO user (username, password) VALUES ('$username', '$password')";
        if (mysqli_query($koneksi, $query)) {
            $success = "Registrasi berhasil! Silakan login.";
        } else {
            $error = "Registrasi gagal: " . mysqli_error($koneksi);
        }
        
    } 
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
</head>
<body>
    <h1>Halaman Registrasi Akun Mahasiswa</h1>
    <?php 
    if (isset($error)) { echo "<p style='color:red;'>$error</p>"; }
    if (isset($success)) { echo "<p style='color:green;'>$success</p>"; }
    ?>
    <form action="register.php" method="POST">
        <table>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Daftar"></td>
            </tr>
        </table>
    </form>
    <br>
    <p>Sudah punya akun? <a href="login.php">Login disini</a></p>
</body>
</html>