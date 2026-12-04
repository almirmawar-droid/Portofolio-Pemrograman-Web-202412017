<!DOCTYPE html>
<html>
<head>
    <title>Latihan Tipe Data PHP</title>
</head>
<body>

<?php
// Variabel bertipe String
$nama = "Mawar";

// Variabel bertipe Integer
$umur = 20;

// Variabel bertipe Float
$ipk = 3.85;

// Variabel bertipe Boolean
$mahasiswaAktif = true;

// Menampilkan tipe data dan nilainya
echo "<h3>Hasil var_dump()</h3>";

echo "Variabel Nama:<br>";
var_dump($nama);

echo "<br><br>Variabel Umur:<br>";
var_dump($umur);

echo "<br><br>Variabel IPK:<br>";
var_dump($ipk);

echo "<br><br>Variabel Mahasiswa Aktif:<br>";
var_dump($mahasiswaAktif);
?>

</body>
</html>