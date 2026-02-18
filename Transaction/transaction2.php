<html>
    <body>
        <form method="POST">
            <table border="1">
                <tr><td>Username</td><td><input type="text" name="username" required=""></td></tr>
                <tr><td>Password</td><td><input type="password" name="password" required=""></td></tr>
                <tr><td colspan="2"><button type="submit" name="btnkirim">Kirim</button></td></tr>
            </table>
        </form>
    </body>
</html>

<?php
if(isset($_POST['btnkirim'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    include('koneksi.php'); // Include your database connection

    // Prepared statement to prevent SQL injection
    $query = "
        INSERT INTO loglogin (id, idlogin, tanggallogin)
        SELECT id, id, NOW()
        FROM login
        WHERE username = ? AND password = ?
        LIMIT 1;
    ";

    // Prepare and bind
    if ($stmt = mysqli_prepare($mysqli, $query)) {
        mysqli_stmt_bind_param($stmt, "ss", $username, $password); // 'ss' for string parameters
        
        // Execute the query
        if (mysqli_stmt_execute($stmt)) {
            echo "Data Berhasil Disimpan";
        } else {
            echo "Gagal, Kasihan deh lu: " . mysqli_error($mysqli);
        }
        
        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing the query: " . mysqli_error($mysqli);
    }
}
?>
