<doctype html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href='icon_pemilu.png' rel='shortcut icon'>
        <link rel="stylesheet" href="input.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
        <title>Latihan PHP</title>
    </head>

    <nav class="navbar navbar-expand-sm bg-dark navbar-dark sticky-top">
    <ul class="navbar-nav">
        <li class="nav-item">
        <a class="nav-link" href="input.php">Pengisian Nilai</a>
        </li>
    <a class="navbar-brand" href="#">For in 10</a>
        <li class="nav-item">
        <a class="nav-link" href="input3.php">Perbandingan</a>
        </li>
    </ul>
    </nav>

<div class="container-fluid p-3 bg-primary text-white text-center mb-0">
    <h1>For in 10</h1>
</div>

    <body>
<div class="container mt-3 col-sm 6">
    <form method="POST">
        <label for="Nilai 1">Nilai 1:</label>
        <input type="number" name="NilaiPertama" required="" placeholder="Isi Nilai"><p>

        <label for="Nilai 2">Nilai 2:</label>
        <input type="number" name="NilaiKedua" required="" placeholder="Isi Nilai"><p>

        <button class="bg-primary text-white" type="submit" name="btnsubmit">Submit</button> <br>
    
        <?php
            if (isset($_POST['btnsubmit'])) {
                $pertama = $_POST['NilaiPertama'];
                $kedua = $_POST['NilaiKedua'];

                // Check if the first number is greater than the second
                if ($pertama > $kedua) {
                    // Loop to count down from $pertama to $kedua
                    for ($i = $pertama; $i >= $kedua; $i--) {
                        echo "<br>Angka: $i";
                    }
                }
                 
                else {
                    // Loop to count up from $pertama to $kedua
                    for ($i = $pertama; $i <= $kedua; $i++) {
                        echo "<br>Angka: $i";
                    }
                }
            } 
            else {
                echo "<br><br>Isikan Terlebih Dahulu";
            }
        ?>
</div>
</body>
