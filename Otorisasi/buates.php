<?php

session_start();
$_SESSION['namamahasiswa']='Muhammad Fazrie Isa';
$_SESSION['alamat']='Sukabumi';
echo "Session berhasil dibuat";
?>
<p>
<a href="panggil.php">Ke Halaman Berikutnya</a>
</p>