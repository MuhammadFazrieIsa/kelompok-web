<doctype html>
    <head>
        <title>Latihan PHP</title>
    </head>
    <body>
        <?php
        $nama= "Muhammad Fazrie Isa";
        $segitiga= 2 * 18;
        $umur= 20;
        $a = 2;
        $b = 5;
        $c = $a * $b;
        if($umur > 18){
            $ket="Dewasa";
        }
        elseif($umur > 12){
            $ket="Remaja";
        }
        else{
            $ket="Balita";
        }
            echo "Selamat Datang <br>"
            .$nama."</b>";
            echo "<br> Selamat Datang <br>
            di <b>Politeknik Sukabumi </b>";
            echo "<br> Umurnya = " .$umur. "<br>
            <b>Keterangan " .$ket. "</b>";
            echo "<br> <p style='color:blue;'> Hasil = ".$a * $b. "</p> <br>";
            ?>  
    </body>
</html>
            
