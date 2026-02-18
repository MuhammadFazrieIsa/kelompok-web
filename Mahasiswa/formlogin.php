<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="formlogin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</head>
<body>

<form id="loginForm" method="POST" action="otentikasilogin.php">
    <table>
        <tr><td>Username</td><td><input type="text" name="username" required=""></td></tr>
        <tr><td>Password</td><td><input type="password" name="password" required=""></td></tr>
        <tr><td colspan="2"><button type="submit" name="btnkirim">Login</button></td></tr>
    </table>
</form>

<script>
    <?php if ($toastrMessage): ?>
        toastr.<?php echo $toastrType; ?>("<?php echo $toastrMessage; ?>", "<?php echo $toastrType == 'error' ? 'Error' : 'Success'; ?>", {
            "positionClass": "toast-top-right",
            "timeOut": "5000",
        });
    <?php endif; ?>
</script>

</body>
</html>