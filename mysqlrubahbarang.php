<?php
if(isset($_POST['btnkirim'])){
    $namabarang=$_POST['namabarang'];
    $stok=$_POST['stok'];
    $satuan=$_POST['satuan'];
    $idbarang = $_POST['idbarang'];

    include('mysqlkoneksi.php');

    $query = "UPDATE barang SET 
    namabarang = '".$namabarang."',
    satuan = '".$satuan."',
    stok = '".$stok."'
    WHERE idbarang = '".$idbarang."'";
    if(mysqli_query($mysqli, $query)){
        echo "Data Berhasil Dirubah";
    }
    else{
        echo "Gagal, Kasihan deh lu: ".mysqli_error($mysqli);
    }
}
?>