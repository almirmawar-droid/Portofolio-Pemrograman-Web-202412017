<!DOCTYPE html>
<html>
<head>
    <title>Latihan Indexed Array PHP</title>
</head>
<body>

<?php
// Membuat indexed array berisi nama teman sekelas
$teman = ["Andi", "Budi", "Siti", "Rina", "Dewi"];

// Menampilkan isi array menggunakan foreach
echo "<h3>Daftar Nama Teman Sekelas</h3>";

foreach ($teman as $nama) {
    echo $nama . "<br>";
}
?>

</body>
</html>