<?php
if(isset($_GET['namamahasiswa']))
{
    session_start();
    echo $_SESSION['namamahasiswa'];

}
else
{
    echo "Isikan Terlebih Dahulu";
}

?>
<p>
<a href="panggil2.php">Ke Halaman Berikutnya</a>
</p>