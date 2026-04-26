<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('location:login_tm.php');
    exit();
}
include "koneksi_tm.php";
$nis = $_GET['nis'];
$query = "SELECT * FROM tb_siswa WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($hasil);
?>
<html>
<head><title>Detail Data</title></head>
<body>
<p>Halo, <b><?php echo $_SESSION['username']; ?></b> | <a href="logout_tm.php">Logout</a></p>
<h2>Detail Data Siswa</h2>
<table border="1">
    <tr><td>NIS</td><td> : </td><td><?php echo $data['nis']; ?></td></tr>
    <tr><td>Nama</td><td> : </td><td><?php echo $data['nama']; ?></td></tr>
</table>
<br><a href="tampil_tm.php">Kembali</a>
</body>
</html>