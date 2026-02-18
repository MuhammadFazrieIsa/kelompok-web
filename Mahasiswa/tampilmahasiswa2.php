<html>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <h3>Tampil Data Mahasiswa</h3>
    <link rel="stylesheet" href="tampilmahasiswa.css">
    <body>
    
    <table border="1"> 
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
            <th>Kode Jurusan</th>
            <th>Tanggal Lahir</th>
            <th>Aksi</th>
        </tr>
        
        <?php
        // Check if the nim is passed from the login page
        if (isset($_POST['nim'])) {
            $nim = $_POST['nim'];
            include('koneksi.php');

            // Query to get mahasiswa details based on nim
            $query = "SELECT * FROM mahasiswa WHERE nim='$nim'";
            $result = mysqli_query($mysqli, $query);
            
            if (mysqli_num_rows($result) > 0) {
                // Fetching and displaying data for the student
                while ($row = mysqli_fetch_array($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['nim'] . "</td>";
                    echo "<td>" . $row['nama'] . "</td>";
                    echo "<td>" . $row['jenis_kelamin'] . "</td>"; 
                    echo "<td>" . $row['alamat'] . "</td>";
                    echo "<td>" . $row['kode_jur'] . "</td>";
                    echo "<td>" . $row['tanggal_lahir'] . "</td>";
                    echo "<td>";
                    echo "<form method='POST' action='hapusbarang.php'>";
                    echo "<input type='hidden' name='nim' value='" . $row['nim'] . "'>";
                    echo "<input type='submit' name='hapus' value='Hapus'>";
                    echo "</form>";
                    echo "<form method='POST' action='editbarang.php'>";
                    echo "<input type='hidden' name='nim' value='" . $row['nim'] . "'>";
                    echo "<input type='submit' name='edit' value='Edit'>";
                    echo "</form>";
                    echo "</td>";
                    echo "</tr>";
                    echo "<input type='submit' name='edit' value='Edit'>";
                }
            } else {
                echo "<tr><td colspan='7'>No student data found for NIM $nim</td></tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No NIM provided!</td></tr>";
        }
        ?>
        
        <!-- Add new student form -->
        <form method="POST" action="simpanmahasiswa.php">
            <tr>
                <td><input type="text" name="nim" required></td>
                <td><input type="text" name="nama" required></td>
                <td>
                    <select name="jenis_kelamin" required>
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

    </table>

    </body>
</html>
