<?php
session_start();

    if (isset($_POST['submitname'])) {
        $username = $_POST['username'];
        $_SESSION['usernames'][] = $username;
        $msgusername = "Username " . $username . " Berhasil Ditambahkan!";
    }

    if (isset($_POST['submitpw'])) {
        $password = $_POST['password'];
        $_SESSION['passwords'][] = $password;
        $msgpassword = "Password " . $password . " Berhasil Ditambahkan!";
    }

    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        if (in_array($username, $_SESSION['usernames']) && in_array($password, $_SESSION['passwords'])) {
            $_SESSION['islogin'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['password'] = $password;
            header("Location: index.php");
            exit;
        } else {
            $msg = "Login Gagal!";
        }
    }

?>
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
        <input type="text" name="username" id="username" required>
        <button type="submit" name="submitname">Tambah Username</button>
    </form>

    <?php if (isset($msgusername)) { 
        echo "<p>$msgusername</p>"; 
    } ?>

    <h1>Tambahkan Password</h1>
    <form method="POST">
        <input type="text" name="password" id="password" required>
        <button type="submit" name="submitpw">Tambah Password</button>
    </form>

    <?php if (isset($msgpassword)) { 
        echo "<p>$msgpassword</p>"; 
    } ?>

    <h1>Silahkan Login</h1>
    <form method="POST">
        <table>
            <tr>
                <td>
                    <label>Username</label>
                </td>
                <td>
                    <input type="text" name="username" id="username" required><br>
                </td>
            </tr>
            <tr>
                <td>
                    <label>Password</label>
                </td>
                <td>
                    <input type="text" name="password" id="password" required><br>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><button type="submit" name="login">Login</button></td>
            </tr>
            
        </table>
    </form>
    
    <?php if (isset($msg)) { 
        echo "<p>$msg</p>"; 
    } ?>
</body>
</html>

