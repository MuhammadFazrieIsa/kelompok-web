<?php
if (isset($_POST['btnkirim'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    include('koneksi.php');

    // Prepare and bind the statement
    $stmt = $mysqli->prepare("SELECT * FROM login WHERE username=? AND password=SHA1(?)");
    $stmt->bind_param("ss", $username, $password);

    // Execute the statement
    $stmt->execute();

    // Store the result
    $stmt->store_result();

    // Check if a row is found
    if ($stmt->num_rows > 0) {
        echo "Yey anda Login";
    } else {
        echo "Gagal, Kasihan deh lu.";
    }

    // Close the statement
    $stmt->close();
}
?>
