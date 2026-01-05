<?php include 'config/koneksi.php'; ?>

<h2>Rapot Siswa</h2>

<form method="get">
    Pilih Siswa:
    <select name="siswa">
        <?php
        $q=mysqli_query($koneksi,"SELECT * FROM siswa");
        while($s=mysqli_fetch_array($q)){
            echo "<option value='$s[id_siswa]'>$s[nama]</option>";
        }
        ?>
    </select>
    <button>Lihat Rapot</button>
</form>

<?php
if(isset($_GET['siswa'])){
$id = $_GET['siswa'];

$q=mysqli_query($koneksi,"SELECT siswa.nama, mapel.nama_mapel, nilai.nilai 
FROM nilai 
JOIN siswa ON nilai.id_siswa=siswa.id_siswa
JOIN mapel ON nilai.id_mapel=mapel.id_mapel
WHERE siswa.id_siswa='$id'");

echo "<table border=1>
<tr><th>Mapel</th><th>Nilai</th></tr>";

while($r=mysqli_fetch_array($q)){
    echo "<tr>
            <td>$r[nama_mapel]</td>
            <td>$r[nilai]</td>
          </tr>";
}
echo "</table>";
}
?>
