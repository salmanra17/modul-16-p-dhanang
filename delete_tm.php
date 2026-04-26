<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header('location:login_tm.php');
    exit();
}
include "koneksi_tm.php";
$nis = $_GET['nis'];
$query = "DELETE FROM tb_siswa WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);
if ($hasil) {
    header('location:tampil_tm.php');
} else {
    echo "Gagal hapus!";
}
?>