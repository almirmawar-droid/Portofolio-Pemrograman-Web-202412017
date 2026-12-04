<!DOCTYPE html>
<html>
<head>
    <title>Latihan Function PHP</title>
</head>
<body>

<?php
// Membuat fungsi sapa
function sapa($nama, $waktu) {
    return "Selamat " . $waktu . ", " . $nama . "!";
}

// Memanggil fungsi
echo sapa("Budi", "Pagi");
?>

</body>
</html>