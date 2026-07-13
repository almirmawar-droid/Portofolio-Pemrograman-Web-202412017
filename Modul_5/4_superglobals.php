<form method="get" action="4_superglobals.php">
    Nama: <input type="text" name="nama">
    <input type="submit" value="Kirim">
</form>

<?php
if (isset($_GET['nama'])) {
    $nama = htmlspecialchars($_GET['nama']);
    echo "Halo, " . $nama . "!";
}
?>