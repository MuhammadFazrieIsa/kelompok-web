<?php
include('mysqlkoneksi.php');
$idbarang = $_GET['idbarang'];
    $query = "DELETE FROM barang
    WHERE idbarang = '".$idbarang."'";
    $hapus=mysqli_query($mysqli, $query);
    if($hapus){
        echo "Data Berhasil Dirubah";
    }
    else{
        echo "Gagal, Kasihan deh lu: ".mysqli_error($mysqli);
    }
?>