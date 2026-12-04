<!DOCTYPE html>
<html>
<head>
    <title>Latihan Foreach PHP</title>
</head>
<body>

<?php
// Membuat array
$buah = ["Apel", "Jeruk", "Mangga", "Pisang", "Anggur"];

// Menampilkan semua elemen array menggunakan foreach
echo "Daftar Buah:<br>";

foreach ($buah as $item) {
    echo "- " . $item . "<br>";
}
?>

</body>
</html>