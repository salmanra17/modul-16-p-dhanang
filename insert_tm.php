<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header('location:login_tm.php');
    exit();
}
include "koneksi_tm.php";

if (isset($_POST['submit'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $query = "INSERT INTO tb_siswa (nis,nama) VALUES ('$nis','$nama')";
    $hasil = mysqli_query($koneksi, $query);
    if ($hasil) {
        header('location:tampil_tm.php');
    }
}
?>
<html>
<head><title>Insert Data</title></head>
<body>
<p>Halo, <b><?php echo $_SESSION['username']; ?></b> | <a href="logout_tm.php">Logout</a></p>
<h2>Tambah Data Siswa</h2>
<form method="POST" action="">
    <table>
        <tr>
            <td>NIS</td>
            <td> : </td>
            <td><input type="text" name="nis"></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td> : </td>
            <td><input type="text" name="nama"></td>
        </tr>
        <tr>
            <td><input type="submit" name="submit" value="Simpan"></td>
        </tr>
    </table>
</form>
<a href="tampil_tm.php">Kembali</a>
</body>
</html>