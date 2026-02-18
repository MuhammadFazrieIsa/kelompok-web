<!DOCTYPE html>
<html lang="en">
<head>
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet"/>

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>


<?php
if (isset($_POST['btnkirim'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    include('koneksi.php');

    // Prepare query to prevent SQL injection
    $query = "SELECT * FROM login WHERE username=? AND password=SHA1(?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ss", $username, $password); // "ss" means two strings
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        // Success: User logged in
        echo "<script>
            toastr.success('Yey, Anda berhasil login $username');
            window.location.href = 'dashboard.php'; // Redirect to a dashboard or homepage after successful login
        </script>";
    } else {
        // Failure: Invalid username/password
        echo "<script>
            toastr.error('Gagal, Kasihan deh lu!');
        </script>";
    }

    $stmt->close();
}
?>
</html>
