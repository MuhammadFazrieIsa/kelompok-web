<doctype html>
    <head>
        <title>Latihan PHP</title>
    </head>
    <body>
    <form method="POST">
        <label for="Alas">Alas:</label><br>
        <input type="number" name="intalas" required="" placeholder="Isi Alas"><p>
        <label for="Alas">Tinggi:</label><br>
        <input type="number" name="inttinggi" required="" placeholder="Isi Tinggi"><p>
        <button type="submit" name="btnsubmit">Submit</button>
        <button type="reset" name="btnreset" onclick="clearResult()">Reset</button>

    </form>
    <?php
    if(isset($_POST['btnsubmit']))
    {
        $alas = $_POST['intalas'];
        $tinggi = $_POST['inttinggi'];
        $rumus = 0.5;

        echo "Hasil = ".$rumus * $alas * $tinggi. "<br>";
    }
    else
    {
        echo "Isikan Terlebih Dahulu";
    }
    ?>
    </body>

    <script>
        function clearResult() {
            document.body.querySelector('form').submit();
        }
</script>
</html>
            
