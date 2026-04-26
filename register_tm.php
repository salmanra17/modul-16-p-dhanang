<?php
include "koneksi_tm.php";

$pesan = "";

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // enkripsi password
    $level = $_POST['level'];

    // cek apakah username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "Username sudah dipakai!";
    } else {
        $query = "INSERT INTO tb_user (username, password, level) VALUES ('$username', '$password', '$level')";
        $hasil = mysqli_query($koneksi, $query);
        if ($hasil) {
            $pesan = "Registrasi berhasil! <a href='login.php'>Login sekarang</a>";
        } else {
            $pesan = "Registrasi gagal!";
        }
    }
}
?>

<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register User</h2>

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
            <td>Level</td>
            <td> : </td>
            <td>
                <select name="level">
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
            </td>
        </tr>
        <tr>
            <td><input type="submit" name="submit" value="Daftar"></td>
        </tr>
    </table>
</form>

<p>Sudah punya akun? <a href="login.php">Login</a></p>

</body>
</html>