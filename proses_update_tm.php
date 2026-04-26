<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header('location:login_tm.php');
    exit();
}
include "koneksi_tm.php";
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$query = "UPDATE tb_siswa SET nama='$nama' WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);
if ($hasil) {
    header('location:tampil_tm.php');
} else {
    echo "Gagal update!";
}
?>