<html>
    <body>
        <form method="POST">
            <table border="1">
                <tr><td>Username</td><td><input type="text" name="username" required=""></td></tr>
                <tr><td>Password</td><td><input type="password" name="password" required=""></td></tr>
                <tr><td colspan="2"><button type="submit" name="btnkirim">Simpan</button></td></tr>
            </table>
        </form>
            <table border="1"> 
                <tr>
                    <th>ID</th>
                </tr>
                <?php
                if(isset($_POST['btnkirim'])){
                    $username = $_POST['username'];
                    $password = $_POST['password'];
                    include('koneksi.php');

                    // Corrected query (fixed syntax error)
                    $query = "SELECT id FROM login WHERE username = '$username' AND password = '$password';";

                    // Run the query
                    $result = mysqli_query($mysqli, $query);

                    // Check if there are any results
                    if(mysqli_num_rows($result) > 0){
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>".$row['id']."</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3'>Gagal, Kasihan deh lu: ".mysqli_error($mysqli)."</td></tr>";
                    }
                }
                ?>
            </table>
    </body>
</html>

