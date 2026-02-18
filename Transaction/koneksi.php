<?php
$mysqli = mysqli_connect("localhost","root","","transaction");

if (!$mysqli) {
    echo "Gagal Koneksi Karena: " .mysqli_connect_error();
    exit();
}
else{
}
?>