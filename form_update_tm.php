<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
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
<head><title>Edit Data</title></head>
<body>
<p>Halo, <b><?php echo $_SESSION['username']; ?></b> | <a href="logout_tm.php">Logout</a></p>
<h2>Edit Data Siswa</h2>
<form method="POST" action="proses_update_tm.php">
    <table border="1">
        <tr>
            <td>NIS</td>
            <td> : </td>
            <td><input type="text" name="nis" value="<?php echo $data['nis']; ?>" readonly></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td> : </td>
            <td><input type="text" name="nama" value="<?php echo $data['nama']; ?>"></td>
        </tr>
        <tr>
            <td><input type="submit" name="submit" value="Simpan"></td>
        </tr>
    </table>
</form>
<a href="tampil_tm.php">Kembali</a>
</body>
</html>