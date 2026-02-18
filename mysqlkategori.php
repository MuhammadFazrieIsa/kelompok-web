<tr>
  <td>Kategori</td>
  <td>
    <select name="idkategori" required>
      <option value="">Pilih Kategori</option>
      <option value="Elektronik">Elektronik</option>
      <option value="Biasa">Biasa</option>
      <option value="Pakaian">Pakaian</option>
      <option value="Boneka">Boneka</option>
      <?php
        include("mysqlkoneksi.php");

        $query = "SELECT * FROM kategori"; 
        $hasil = mysqli_query($mysqli, $query);

        if ($hasil) {
          while ($row - mysqli_fetch_array($hasil)) {
            echo "<option value='{$row['id']}'>{$row['namakategori']}</option>"; 
          }
        } else {
          echo "<option value=''>Tidak ada kategori</option>"; 
        }
      ?>
    </select>
  </td>
</tr>
