<?php
$mysqli = mysqli_connect("localhost","root","","barang");

if (!$mysqli) {
    echo "Gagal Koneksi Karena: " .mysqli_connect_error();
    exit();
}
else{
    echo "Berhasil<br>";
}
?>