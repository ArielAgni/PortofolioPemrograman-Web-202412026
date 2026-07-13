<!DOCTYPE html>
<html>
<body>

<form method="get" action="M5,14,1.php">
    Nama: <input type="text" name="nama">
    <input type="submit" value="Kirim">
</form>

<br>

<?php
if (isset($_GET['nama'])) {
    $nama = htmlspecialchars($_GET['nama']);
    echo "Halo, " . $nama . "!";
}
?>

</body>
</html>