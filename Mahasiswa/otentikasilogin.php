<?php

if (isset($_POST['btnkirim'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    include('koneksi.php');

    // Query to check if username and password match
    $query = "SELECT * FROM login WHERE username='$username' AND password=SHA1('$password')";

    $result = mysqli_query($mysqli, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $nim = $row['nim'];  // Get the nim from the result

        // Pass nim to the next page
        echo "Yey anda Login " . $username;

        // Send nim as hidden field to tampilmahasiswa2.php
        echo "<form method='POST' action='tampilmahasiswa2.php'>";
        echo "<input type='hidden' name='nim' value='" . $nim . "'>";
        echo "<button type='submit' name='submit'>Go to Tampil Mahasiswa</button>";
        echo "</form>";
        
    } else {
        echo "Gagal, Kasihan deh lu: Invalid username or password!";
    }

    // Free the result
    mysqli_free_result($result);
}

?>