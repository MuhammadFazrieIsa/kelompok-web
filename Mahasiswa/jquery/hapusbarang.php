<?php
include('koneksi.php');
if (isset($_POST['hapus'])) {
    $nim = $_POST['nim']; // Get the NIM of the student to delete

    // Prepare the DELETE query
    $stmt = $mysqli->prepare("DELETE FROM mahasiswa WHERE nim = ?");
    $stmt->bind_param("s", $nim); // "s" indicates that the parameter is a string (NIM)

    // Execute the query
    if ($stmt->execute()) {
        // Redirect to the page where data is displayed after deletion
        header("Location: tampilmahasiswa.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the prepared statement
    $stmt->close();
}
?>