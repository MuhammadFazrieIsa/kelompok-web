<html>
    <h3>Tampil Data Barang</h3>
    <body>
    
    <table border="1"> 
        <tr>
            <th>ID Barang</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Satuan<th>
        </tr>
        <?php
        include('mysqlkoneksi.php'); 
        $query = "SELECT * FROM barang"; 
        $result = mysqli_query($mysqli, $query);
        
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_row($result)) {
                echo "<tr>";
                echo "<td>".$row['idbarang']."</td>";
                echo "<td>".$row['namabarang']."</td>";
                echo "<td>".$row['stok']."</td>"; 
                echo "<td>".$row['satuan']."</td>"; 
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='2'>0 hasil</td></tr>";
        }
        ?>
    </table>
    </body>
</html>