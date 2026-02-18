<?php
include('mysqlkoneksi.php');
$idbarang=$_GET['idbarang'];
$query="SELECT * FROM barang WHERE idbarang='" .$idbarang."'";
$result = mysqli_query($mysqli, $query);
if (mysqli_num_rows($result) == 0) {
    echo "Data tidak ditemukan";
}
else{
    $row = mysqli_fetch_array($result);
}
?>
<h3>Tampil Edit Barang<h3>
<html>
    <head>
        <link rel="stylesheet" href="mysql.css">
    </head>
    <body>
        <form method="POST" action="mysqlrubahbarang.php">
            <input type="hidden" name="idbarang" value="<?=$row['idbarang']?>">
            <table>
                <tr><td>Nama Barang</td><td><input type="text" name="namabarang" required="" value="<?=$row['namabarang']?>"></td></tr>
                <tr><td>Satuan</td>
                    <td><select name="satuan" required="">
                        <option value="" <?php echo ($row['satuan'] == '')? 'selected': '';?>>Pilih Satuan</option>
                        <option value="Pcs" <?php echo ($row['satuan'] == 'Pcs')? 'selected': '';?>>Pcs</option>
                        <option value="Kg" <?php echo ($row['satuan'] == 'Kg')? 'selected': '';?>>Kg</option>
                        <option value="Ikat" <?php echo ($row['satuan'] == 'Ikat')? 'selected': '';?>>Ikat</option>
                    </select></td>
                </tr>
                <tr><td>Stok</td><td><input type="number" name="stok" required="" value="<?=$row['stok']?>"></td></tr>
                <tr><td colspan="2"><button type="submit" name="btnkirim">Simpan</button>
                <button type="button" name="kembali" onlclick="history.go(-1)">Kembali</button></td></tr>
            </table>
        </form>
    </body>
</html>
