<?php
include "Tugas_koneksi.php";

$data = $conn->query("SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
</head>
<body>

<h2>Data Produk Toko</h2>

<a href="Tugas_tambah.php">Tambah Produk Baru</a>

<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Nama Produk</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php while($row = $data->fetch_assoc()) { ?>

<tr>
    <td><?= $row['id_produk']; ?></td>
    <td><?= $row['nama_produk']; ?></td>
    <td><?= $row['harga']; ?></td>
    <td><?= $row['stok']; ?></td>
    <td>
        <a href="tugas_edit.php?id=<?= $row['id_produk']; ?>">Edit</a>

        |

        <a href="Tugas_Hapus.php?id=<?= $row['id_produk']; ?>"
        onclick="return confirm('Yakin ingin menghapus?')">
        Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>