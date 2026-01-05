<?php
session_start();
include 'config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Input Nilai</title>
<link rel="stylesheet" href="css/nilai.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <h2>📘 RAPOT</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="data_siswa.php">👨‍🎓 Data Siswa</a>
    <a class="active" href="nilai.php">📝 Input Nilai</a>
    <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<div class="topbar">
<button onclick="toggleSidebar()">☰</button>
<span>Input Nilai Siswa</span>
</div>

<div class="container">

<div class="card">
<form method="post">

<input type="text" name="mapel" placeholder="Nama Mata Pelajaran" required>

<div class="table-card">
<table>
<tr>
<th>No</th>
<th>NIS</th>
<th>Nama</th>
<th>Nilai</th>
</tr>

<?php
$no = 1;
$siswa = mysqli_query($koneksi,"SELECT * FROM siswa ORDER BY nama_siswa ASC");
while($s = mysqli_fetch_assoc($siswa)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $s['NIS'] ?></td>
<td><?= $s['nama_siswa'] ?></td>
<td>
<input type="number" name="nilai[<?= $s['NIS'] ?>]" min="0" max="100" required class="nilai">
</td>
</tr>
<?php } ?>

</table>
</div>

<button name="simpan" class="btn">💾 Simpan Semua Nilai</button>

</form>
</div>

<?php
if(isset($_POST['simpan'])){
    $mapel = $_POST['mapel'];
    $nilai = $_POST['nilai'];

    foreach($nilai as $nis => $angka){
        mysqli_query($koneksi,"INSERT INTO nilai (NIS,mapel,nilai)
        VALUES ('$nis','$mapel','$angka')");
    }

    echo "<script>alert('Semua nilai berhasil disimpan');location='nilai.php';</script>";
}
?>

</div>
</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("hide");
}
</script>

</body>
</html>
