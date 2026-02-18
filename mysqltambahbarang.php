<html>
    <head>
        <link rel="stylesheet" href="mysql.css">
    </head>
    <body>
        <form method="POST" action="mysqlsimpanbarang.php">
            <table>
                <tr><td>ID Barang</td><td><input type="text" name="idbarang" required=""></td></tr>
                <tr><td>Nama Barang</td><td><input type="text" name="namabarang" required=""></td></tr>
                <tr><td>Satuan</td>
                    <td><select name="satuan" required="">
                        <option value="">Pilih Satuan</option>
                        <option value="Pcs">Pcs</option>
                        <option value="Kg">Kg</option>
                        <option value="Ikat">Ikat</option>
                    </select></td>
                </tr>
                <tr><td>Stok</td><td><input type="number" name="stok" required=""></td></tr>
                <tr><td colspan="2"><button type="submit" name="btnkirim">Simpan</button></td></tr>
            </table>
        </form>
    </body>
</html>
