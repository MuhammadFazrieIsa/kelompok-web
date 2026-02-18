<html>
    <h3>Tampil Login</h3>
    <body>
    
    <table border="1"> 
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Password</th>
        </tr>
        <?php
        include('koneksi.php'); 
        $query = "SELECT * FROM login"; 
        $result = mysqli_query($mysqli, $query);
        $i=1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['username']."</td>";
                echo "<td>".$row['password']."</td>"; 
                echo "</tr>";
                $i++;
            }
        } else {
            echo "<tr><td colspan='3'>0 hasil</td></tr>";
        }
        ?>
    </table>
    </body>
</html>