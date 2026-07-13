<?php
include "Tugas_koneksi.php";

$id = $_GET['id'];

$data = $conn->query("SELECT * FROM produk WHERE id_produk='$id'");
$row = $data->fetch_assoc();

if(isset($_POST['update'])){

    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $conn->query("UPDATE produk SET

    nama_produk='$nama',
    harga='$harga',
    stok='$stok'

    WHERE id_produk='$id'");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>

<h2>Edit Produk</h2>

<form method="POST">

Nama Produk <br>
<input type="text"
name="nama_produk"
value="<?= $row['nama_produk']; ?>">

<br><br>

Harga <br>
<input type="number"
name="harga"
value="<?= $row['harga']; ?>">

<br><br>

Stok <br>
<input type="number"
name="stok"
value="<?= $row['stok']; ?>">

<br><br>

<input type="submit"
name="update"
value="Update">

<a href="Tugas_koneksi.php">Kembali</a>

</form>

</body>
</html>