<?php
session_start();
echo $_SESSION['namamahasiswa'];
?>
<p>
<a href="panggil2.php">Ke Halaman Berikutnya</a>
</p>
<p>
    <!-- silahkan direct ke buat session --->
    <a href="hancurkan.php">Hancurkan Session</a>
</p>