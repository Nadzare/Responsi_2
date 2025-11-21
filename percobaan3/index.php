<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Percobaan 3</title>
</head>
<body>
    <h1>Masukan data kalian</h1>
    <form action="proses.php" method="POST">
        <table>
            <tr>
                <td>Nama: <input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>Umur: <input type="text" name="umur"></td>
            </tr>
            <tr>
                <td>Email: <input type="text" name="email"></td>
            </tr>
            <tr>
                <td><input type="submit" name="submit" value="Submit"></td>
            </tr>
        </table>
    </form>
</body>
</html>