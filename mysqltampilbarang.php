<html>
    <h3>Tampil Data Barang</h3>
    <body>
    
    <table border="1"> 
        <tr>
            <th>ID Barang</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Satuan<th>
            <th>Aksi<th>
        </tr>
        <?php
        include('mysqlkoneksi.php'); 
        $query = "SELECT * FROM barang"; 
        $result = mysqli_query($mysqli, $query);
        $i=1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_array($result)) {
                echo "<tr>";
                echo "<td>".$row['idbarang']."</td>";
                echo "<td>".$row['namabarang']."</td>";
                echo "<td>".$row['stok']."</td>"; 
                echo "<td>".$row['satuan']."</td>";
                echo "<td><a href='mysqlformedit.php?idbarang=".$row['idbarang']."'>Edit</a> 
                <a href='mysqlhapusbarang.php?idbarang=".$row['idbarang']."'>Hapus </a> </td>";
                echo "</tr>";
                $i++;
            }
        } else {
            echo "<tr><td colspan='2'>0 hasil</td></tr>";
        }
        ?>
    </table>
    </body>
</html>