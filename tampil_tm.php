<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('location:login_tm.php');
    exit();
}
include "koneksi_tm.php";
?>

<html>
<head>
    <title>Tampil Data</title>
</head>
<body>

<p>Halo, <b><?php echo $_SESSION['username']; ?></b> | 
Level: <b><?php echo $_SESSION['level']; ?></b> | 
<a href="logout_tm.php">Logout</a></p>

<h2>Data Siswa</h2>

<?php if ($_SESSION['level'] == 'admin'): ?>
<a href="insert_tm.php">+ Tambah Data</a>
<?php endif; ?>

<table border="1">
<tr>
    <th>No</th>
    <th>NIS</th>
    <th>Nama</th>
    <?php if ($_SESSION['level'] == 'admin'): ?>
    <th colspan="3">Action</th>
    <?php endif; ?>
</tr>

<?php
$query = "SELECT * FROM tb_siswa";
$hasil = mysqli_query($koneksi, $query);
$no = 1;
while ($data = mysqli_fetch_array($hasil)) {
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $data['nis']; ?></td>
    <td><?php echo $data['nama']; ?></td>
    <?php if ($_SESSION['level'] == 'admin'): ?>
    <td><a href="detail_tm.php?nis=<?php echo $data['nis']; ?>">Detail</a></td>
    <td><a href="form_update_tm.php?nis=<?php echo $data['nis']; ?>">Edit</a></td>
    <td><a href="delete_tm.php?nis=<?php echo $data['nis']; ?>" onclick="return confirm('Yakin hapus?')">Delete</a></td>
    <?php endif; ?>
</tr>
<?php } ?>
</table>

</body>
</html>