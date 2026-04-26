<?php
session_start();
include "koneksi_tm.php";

$pesan = "";

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = "SELECT * FROM tb_user WHERE username='$username' AND password='$password'";
    $hasil = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_array($hasil);

    if ($data) {
        $_SESSION['username'] = $data['username'];
        $_SESSION['level'] = $data['level'];

        if ($data['level'] == 'admin') {
            header('location:tampil_tm.php');
        } else {
            header('location:tampil_tm.php');
        }
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<?php if ($pesan != "") echo "<p>$pesan</p>"; ?>

<form method="POST" action="">
    <table>
        <tr>
            <td>Username</td>
            <td> : </td>
            <td><input type="text" name="username"></td>
        </tr>
        <tr>
            <td>Password</td>
            <td> : </td>
            <td><input type="password" name="password"></td>
        </tr>
        <tr>
            <td><input type="submit" name="submit" value="Login"></td>
        </tr>
    </table>
</form>

<p>Belum punya akun? <a href="register_tm.php">Register</a></p>

</body>
</html>