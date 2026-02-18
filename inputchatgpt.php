<?php
session_start(); // Start the session to persist data across multiple form submissions

if(isset($_POST['btnsubmit'])) {
    // Fetch form values
    $nama = $_POST['Nama'];
    $nim = $_POST['NIM'];
    $kelas = $_POST['Kelas'];
    $jurusan = $_POST['Jurusan'];
    $absen = $_POST['NilaiAbsen'];
    $praktik = $_POST['NilaiPraktik'];
    $uts = $_POST['NilaiUTS'];
    $uas = $_POST['NilaiUAS'];

    // Define the weightings for final grades
    $akhirabsenuas = 25 / 100;
    $akhirpraktik = 30 / 100;
    $akhiruts = 20 / 100;

    // Calculate final grade
    $nilaiAkhir = ($absen * $akhirabsenuas) + ($praktik * $akhirpraktik) + ($uts * $akhiruts) + ($uas * $akhirabsenuas);

    // If session data doesn't exist, initialize it as an empty array
    if (!isset($_SESSION['data'])) {
        $_SESSION['data'] = [];
    }

    // Add the new record to session data
    $_SESSION['data'][] = [
        'nama' => $nama,
        'nim' => $nim,
        'kelas' => $kelas,
        'jurusan' => $jurusan,
        'absen' => $absen,
        'praktik' => $praktik,
        'uts' => $uts,
        'uas' => $uas,
        'nilaiAkhir' => $nilaiAkhir
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="icon_pemilu.png" rel="shortcut icon">
    <link rel="stylesheet" href="bootstraputsstyle.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    <title>Latihan PHP</title>
</head>
<body>
    <div class="container-fluid p-3 bg-primary text-white text-center mb-0">
        <h1>Pengisian Nilai</h1>
        <p>Disertai Perbandingan dan Duplikat!</p>
    </div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-sm-6">
                <form method="POST">
                    <div class="form-group">
                        <label for="Nama">Nama:</label><br>
                        <input type="text" name="Nama" required placeholder="Isi Nama Anda"><p>
                    </div>
                    <div class="form-group">
                        <label for="NIM">NIM:</label><br>
                        <input type="text" name="NIM" required placeholder="Isi NIM Anda"><p>
                    </div>
                    <div class="form-group">
                        <label for="Kelas">Kelas:</label><br>
                        <input type="radio" name="Kelas" value="Reguler"> Reguler<br>
                        <input type="radio" name="Kelas" value="N"> Non-Reguler<p>
                    </div>
                    <label for="Jurusan">Jurusan:</label><br>
                    <input type="radio" name="Jurusan" value="Teknik Komputer">Teknik Komputer<br>
                    <input type="radio" name="Jurusan" value="Teknik Mesin">Teknik Mesin<p>

                    <label for="NilaiAbsen">Nilai Absen:</label><br>
                    <input type="number" name="NilaiAbsen" required placeholder="Isi Nilai"><p>

                    <label for="NilaiPraktik">Nilai Praktik:</label><br>
                    <input type="number" name="NilaiPraktik" required placeholder="Isi Nilai"><p>

                    <label for="NilaiUTS">Nilai UTS:</label><br>
                    <input type="number" name="NilaiUTS" required placeholder="Isi Nilai"><p>

                    <label for="NilaiUAS">Nilai UAS:</label><br>
                    <input type="number" name="NilaiUAS" required placeholder="Isi Nilai"><p>

                    <button type="submit" name="btnsubmit" class="btn btn-primary">Submit</button>
                    <button type="reset" name="btnreset" class="btn btn-warning">Reset</button>
                </form>
            </div>
        </div>

        <div class="col-sm-12 mt-4">
            <?php if (isset($_SESSION['data']) && count($_SESSION['data']) > 0): ?>
                <table class="table table-bordered table-hover bg-dark text-white">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Nilai Absen</th>
                            <th>Nilai Praktik</th>
                            <th>Nilai UTS</th>
                            <th>Nilai UAS</th>
                            <th>Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1; // Initialize the row number
                        foreach ($_SESSION['data'] as $entry):
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $entry['nama']; ?></td>
                                <td><?php echo $entry['nim']; ?></td>
                                <td><?php echo $entry['kelas']; ?></td>
                                <td><?php echo $entry['jurusan']; ?></td>
                                <td><?php echo $entry['absen']; ?></td>
                                <td><?php echo $entry['praktik']; ?></td>
                                <td><?php echo $entry['uts']; ?></td>
                                <td><?php echo $entry['uas']; ?></td>
                                <td><?php echo number_format($entry['nilaiAkhir'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
