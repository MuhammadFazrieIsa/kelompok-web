<doctype html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href='icon_pemilu.png' rel='shortcut icon'>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
        <title>Latihan PHP</title>
    </head>

    <nav class="navbar navbar-expand-sm bg-dark navbar-dark sticky-top">
    <ul class="navbar-nav">
        <a class="navbar-brand" href="#">Pengisian Nilai</a>
        <li class="nav-item">
        <a class="nav-link" href="input2.php">For in 10</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="input3.php">Perbandingan</a>
        </li>
    </ul>
    </nav>

  <div class="container-fluid p-3 bg-primary text-white text-center mb-0">
    <h1>Pengisian Nilai</h1>
  </div>

  <body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-sm-6">
                <form method="POST" action="nimhasil.php">
                    <label for="Nama">Nama:</label><br>
                    <input type="text" name="Nama" placeholder="Isi Nama Anda"><p>

                    <label for="NIM">NIM:</label><br>
                    <input type="text" name="NIM" required="" placeholder="Isi NIM Anda"><p>

                    <button class="bg-primary text-white" type="submit" name="btnsubmit"><a href="nimhasil.php?Nama=Wildan&NIM=312020127">Submit</a></button>
                    <button class="bg-danger text-white" type="reset" name="btnreset" onclick="clearResult()">Reset</button>
                </form>
            </div>

</html>