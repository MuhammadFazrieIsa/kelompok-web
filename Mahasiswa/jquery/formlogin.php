<?php
session_start();

$loginMessage = '';  // Default message
$toastrMessage = '';  // Message for Toastr notification
$toastrType = '';  // Type of Toastr notification

if (isset($_POST['btnkirim'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    include('koneksi.php');  // Your database connection file

    // Prevent SQL injection by using prepared statements
    $query = "SELECT * FROM login WHERE username=?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify the password with the hashed password in the database
        if (password_verify($password, $user['password'])) {
            // Successful login, store user information in session
            $_SESSION['username'] = $username;

            // Prepare Toastr success message
            $toastrMessage = "Login successful, welcome!";
            $toastrType = "success";

            // Redirect to another page (tampilmahasiswa.php)
            header("Location: tampilmahasiswa.php");
            exit();  // Stop further execution
        } else {
            // Incorrect password
            $toastrMessage = "Invalid password!";
            $toastrType = "error";
        }
    } else {
        // No such user
        $toastrMessage = "Invalid username!";
        $toastrType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</head>
<body>

<div class="container">
    <h2 class="text-center mt-5">Login</h2>
    <form id="loginForm" method="POST" action="otentikasilogin.php">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" name="username" id="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="form-control" name="password" id="password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block" name="btnkirim">Login</button>
    </form>
</div>

<script>
    <?php if ($toastrMessage): ?>
        toastr.<?php echo $toastrType; ?>("<?php echo $toastrMessage; ?>", "<?php echo $toastrType == 'error' ? 'Error' : 'Success'; ?>", {
            "positionClass": "toast-top-right",  // You can customize this for different positions
            "timeOut": "5000",  // The notification will disappear after 5 seconds
        });
    <?php endif; ?>
</script>

</body>
</html>
