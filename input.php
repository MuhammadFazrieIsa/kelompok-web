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
                <form method="POST">
                    <label for="Nama">Nama:</label><br>
                    <input type="text" name="Nama" required="" placeholder="Isi Nama Anda"><p>

                    <label for="NIM">NIM:</label><br>
                    <input type="text" name="NIM" required="" placeholder="Isi NIM Anda"><p>

                    <label for="Kelas">Kelas:</label><br>
                    <input type="radio" name="Kelas" value="Reguler"> Reguler<br>
                    <input type="radio" name="Kelas" value="N"> Non-Reguler<p>

                    <label for="Jurusan">Jurusan:</label><br>
                    <input type="radio" name="Jurusan" value="Teknik Komputer">Teknik Komputer <br>
                    <input type="radio" name="Jurusan" value="Teknik Mesin">Teknik Mesin <p>

                    <label for="Nilai Absen">Nilai Absen:</label><br>
                    <input type="number" name="NilaiAbsen" required="" placeholder="Isi Nilai"><p>

                    <label for="Nilai Praktik">Nilai Praktik:</label><br>
                    <input type="number" name="NilaiPraktik" required="" placeholder="Isi Nilai"><p>

                    <label for="Nilai Absen">Nilai UTS:</label><br>
                    <input type="number" name="NilaiUTS" required="" placeholder="Isi Nilai"><p>

                    <label for="Nilai Absen">Nilai UAS:</label><br>
                    <input type="number" name="NilaiUAS" required="" placeholder="Isi Nilai"><p>

                    <button class="bg-primary text-white" type="submit" name="btnsubmit">Submit</button>
                    <button class="bg-danger text-white" type="reset" name="btnreset" onclick="clearResult()">Reset</button>
                </form>
            </div>

            <div class="col-sm-6">
                <?php
                if(isset($_POST['btnsubmit']))
                {
                    $nama = $_POST['Nama'];
                    $nim = $_POST['NIM'];
                    $kelas = $_POST['Kelas'];
                    $jurusan = $_POST['Jurusan'];
                    $absen = $_POST['NilaiAbsen'];
                    $praktik = $_POST['NilaiPraktik'];
                    $uts = $_POST['NilaiUTS'];
                    $uas = $_POST['NilaiUAS'];
                    $akhirabsenuas = 25/100;
                    $akhirpraktik = 30/100;
                    $akhiruts = 20/100;
                    $nilaiakhir = ($absen * $akhirabsenuas) + ($praktik * $akhirpraktik) + ($uts * $akhiruts) + ($uas * $akhirabsenuas);
                    if($nilaiakhir > 85){
                        $ket="Lulus";
                        $huruf="A";
                    }
                    elseif($nilaiakhir > 75){
                        $ket="Lulus";
                        $huruf="B";
                    }
                    elseif($nilaiakhir > 65){
                        $ket="Lulus";
                        $huruf="C";
                    }
                    elseif($nilaiakhir > 55){
                        $ket="Tidak Lulus";
                        $huruf="D";
                    }
                    else{
                        $ket="Tidak Lulus";
                        $huruf="E";
                    }

                    
                    echo "
                    <table class='table table-bordered table-hover'>
                        <tbody>
                            <tr><td>Nama</td><td>".$nama."</td></tr>
                            <tr><td>NIM</td><td>".$nim."</td></tr>
                            <tr><td>Kelas</td><td>".$kelas."</td></tr>
                            <tr><td>Jurusan</td><td>".$jurusan."</td></tr>
                            <tr><td>Nilai Absen</td><td>".$absen."</td></tr>
                            <tr><td>Nilai Praktik</td><td>".$praktik."</td></tr>
                            <tr><td>Nilai UTS</td><td>".$uts."</td></tr>
                            <tr><td>Nilai UAS</td><td>".$uas."</td></tr>
                            <tr><td>Nilai Akhir</td><td>".$nilaiakhir."</td></tr>
                            <tr><td>Predikat</td><td>".$huruf."</td></tr>
                            <tr><td>Keterangan</td><td><b>".$ket."</td></tr>
                        </tbody>
                    </table>";
                }
                else
                {
                    echo "
                    <table class='table table-bordered table-hover'>
                        <tbody>
                            <tr><td>Nama</td><td>Isikan Terlebih Dahulu</td></tr>
                            <tr><td>NIM</td><td>Isikan Terlebih Dahulu</td></tr>
                            <tr><td>Kelas</td><td>Isikan Terlebih Dahulu</td></tr>
                            <tr><td>Jurusan</td><td>Isikan Terlebih Dahulu</td></tr>
                            <tr><td>Nilai Absen</td><td>Isikan Terlebih Dahulu</td></tr>
                            <tr><td>Nilai Praktik</td><td>Isikan Terlebih Dahulu</td></tr>
                            <tr><td>Nilai UTS</td><td>Isikan Terlebih Dahulu</td></tr>
                            <tr><td>Nilai UAS</td><td>Isikan Terlebih Dahulu</td></tr>
                            <tr><td>Nilai Akhir</td><td>Isikan Nilai Dahulu</td></tr>
                            <tr><td>Predikat</td><td>Isikan Nilai Dahulu</td></tr>
                            <tr><td>Keterangan</td><td>Isikan Nilai Dahulu</td></tr>
                        </tbody>
                    </table>";
                }
                ?>
            </div>
        </div>
    </div>
</body>

    <script>
        function clearResult() {
            document.body.querySelector('form').submit();
        }
</script>
</html>