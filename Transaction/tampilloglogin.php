<html>
    <h3>Tampil Log Login</h3>
    <body>
    
    <table border="1"> 
        <tr>
            <th>ID </th>
            <th>ID Login</th>
            <th>Tanggal Login</th>
        </tr>
        <?php
        include('koneksi.php'); 
        $query = "SELECT * FROM loglogin"; 
        $result = mysqli_query($mysqli, $query);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['idlogin']."</td>";
                echo "<td>".$row['tanggallogin']."</td>"; 
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>0 hasil</td></tr>";
        }
        ?>
    </table>

</html>

    </body>
</html>