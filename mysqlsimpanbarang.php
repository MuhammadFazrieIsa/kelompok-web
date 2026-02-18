<?php
if(isset($_POST['btnkirim'])){
    $idbarang=$_POST['idbarang'];
    $namabarang=$_POST['namabarang'];
    $stok=$_POST['stok'];
    $satuan=$_POST['satuan'];

    include('mysqlkoneksi.php');

    $query="INSERT INTO barang(idbarang, namabarang, satuan, stok) VALUES
    ('".$idbarang."','".$namabarang."','".$satuan."','".$stok."')";
    if(mysqli_query($mysqli, $query)){
        echo "Data Berhasil Disimpan";
    }
    else{
        echo "Gagal, Kasihan deh lu: ".mysqli_error($mysqli);
    }
}
?>