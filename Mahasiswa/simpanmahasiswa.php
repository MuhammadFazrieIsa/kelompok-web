<?php
// Include database connection
include('koneksi.php'); // Assuming this is where your $mysqli connection is set up

if (isset($_POST['kirim'])) {
    // Get the form data
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $kode_jur = $_POST['kode_jur'];
    $tanggal_lahir = $_POST['tanggal_lahir'];

    // Prepare the SQL statement to avoid SQL injection
    $stmt = $mysqli->prepare("INSERT INTO mahasiswa (nim, nama, jenis_kelamin, alamat, kode_jur, tanggal_lahir) 
                              VALUES (?, ?, ?, ?, ?, ?)");

    // Bind the parameters to the prepared statement
    $stmt->bind_param("ssssss", $nim, $nama, $jenis_kelamin, $alamat, $kode_jur, $tanggal_lahir);

    // Execute the query
    if ($stmt->execute()) {
        // Redirect to the display page after successful insertion
        header("Location: tampilmahasiswa.php");
        exit();
    } else {
        // Show error if the query fails
        echo "Error: " . $stmt->error;
    }

    // Close the prepared statement
    $stmt->close();
}

// Close the database connection after usage
$mysqli->close();
?>
