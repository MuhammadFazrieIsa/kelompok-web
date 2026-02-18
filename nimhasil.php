<html>
    <body>
        <?php
        if (isset($_GET['NIM']) && isset($_GET['Nama'])) {
            $hasil=$_GET['NIM']; 
            $hasil2=$_GET['Nama'];
            echo "NIM: ".$hasil. "<br>Nama: ".$hasil2;
        }
        else{
            echo "Maaf NIM belum Terisi";

        }
        ?>
    </body>
</html>