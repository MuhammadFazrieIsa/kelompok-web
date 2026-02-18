<?php

if (isset($_POST['btnkirim'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    include('koneksi.php');

    $query="SELECT * FROM login WHERE username='$username' AND password=SHA1('$password')";

    $result = mysqli_query($mysqli, $query);

    if ($result && mysqli_num_rows($result) > 0){
        echo "Yey anda Login " . $username;
        echo "<form method=POST action=hancurkan.php>";
        echo "<button type=submit name=logout>Logout</a>";
    }
    else{
        echo "Gagal, Kasihan deh lu: ".mysqli_error($mysqli);
    }
    
}
?>