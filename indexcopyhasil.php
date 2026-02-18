<?php
    if(isset($_POST['btnsubmit']))
    {
        $alas = $_POST['intalas'];
        $tinggi = $_POST['inttinggi'];

        echo "Hasil = ".$alas * $tinggi. "<br>";
    }
    else
    {
        echo "Isikan Terlebih Dahulu";
    }
    ?>