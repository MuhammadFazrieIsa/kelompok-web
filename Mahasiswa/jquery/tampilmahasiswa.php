<html>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <h3>Tampil Data Mahasiswa</h3>
    <link rel="stylesheet" href="tampilmahasiswa.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    
    <!-- jQuery (necessary for DataTables) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    
    <!-- DataTables JS -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

    <!-- Include jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Include Select2 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <body>
    
    <table id="mahasiswaTable" class="display" border="1"> 
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>Kode Jurusan</th>
                <th>Tanggal Lahir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include('koneksi.php'); 
            $query = "SELECT * FROM mahasiswa"; 
            $result = mysqli_query($mysqli, $query);
            $i=1;
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_array($result)) {
                    echo "<tr>";
                    echo "<td>".$row['nim']."</td>";
                    echo "<td>".$row['nama']."</td>";
                    echo "<td>".$row['jenis_kelamin']."</td>"; 
                    echo "<td>".$row['alamat']."</td>";
                    echo "<td>".$row['kode_jur']."</td>";
                    echo "<td>".$row['tanggal_lahir']."</td>";
                    echo "<td>";
                    echo "<form method='POST' action='hapusbarang.php'>";
                    echo "<input type='hidden' name='nim' value='".$row['nim']."'>";
                    echo "<input type='submit' name='hapus' value='Hapus'>";
                    echo "</form>";
                    echo "<form method='POST' action='editbarang.php'>";
                    echo "<input type='hidden' name='nim' value='".$row['nim']."'>";
                    echo "<input type='submit' name='hapus' value='Edit'>";
                    echo "</form>";
                    echo "</td>";
                    echo "</tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='7'>Tidak ada hasil</td></tr>";
            }
            ?>
        </tbody>
        
        <tfoot>
            <form method="POST" action="simpanmahasiswa.php">
                <tr>
                    <td><input type="text" name="nim" required></td>
                    <td><input type="text" name="nama" required></td>
                    <td>
                        <select id="mySelect2" class="select2" style="width: 100%" name="jenis_kelamin" required>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </td>
                    <td><input type="text" name="alamat" required></td>
                    <td><input type="text" name="kode_jur" required></td>
                    <td><input type="date" name="tanggal_lahir" required></td>
                    <td><input type="submit" name="kirim" value="Tambah"></td>
                </tr>
            </form>
        </tfoot>

    </table>

    <!-- Initialize DataTables -->
    <script>
        $(document).ready( function () {
            $('#mahasiswaTable').DataTable();
        });
        $(document).ready(function() {
        $('#mySelect2').select2();  // Initialize Select2 for the select element

        // Handle button click to get the selected value
        $('#getValueButton').click(function() {
            var selectedValue = $('#mySelect2').val(); // Get selected value
            $('#selectedValue').text('You selected: ' + selectedValue); // Display the selected value
        });
    });
    </script>

    </body>
</html>
