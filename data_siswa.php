<?php
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Siswa</title>
    <link rel="stylesheet" href="css/data-siswa.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="profile">
            <i class="fa fa-user-circle"></i>
            <span>Admin Rapot</span>
        </div>

        <a href="dashboard.php" class="menu active">
            <i class="fa fa-house"></i> Dashboard
        </a>
        <a href="nilai.php" class="menu">
            <i class="fa fa-pen"></i> Input Nilai
        </a>
        <a href="logout.php" class="logout">
            <i class="fa fa-right-from-bracket"></i> Logout
        </a>
    </div>

    <!-- TOGGLE -->
    <button class="toggle-btn" onclick="toggleMenu()">
        <i class="fa fa-bars"></i>
    </button>

    <!-- KONTEN -->
    <div class="content" onclick="closeOnMobile()">
        <div class="container">

            <h2>Data Siswa</h2>

            <!-- FORM INPUT -->
            <div class="card">
                <h3>Input Data Siswa</h3>
                <form method="post">
                    <input type="text" name="NIS" placeholder="NIS" required>
                    <input type="text" name="nama_siswa" placeholder="Nama Siswa" required>
                    <input type="text" name="kelas" placeholder="Kelas" required>
                    <button name="simpan">Simpan</button>
                </form>
            </div>

            <!-- IMPORT -->
            <div class="card">
                <h3>Import Data (CSV)</h3>
                <form method="post" enctype="multipart/form-data">
                    <input type="file" name="file" required>
                    <button name="import">Import</button>
                </form>
            </div>

            <!-- PROSES -->
            <div class="notif">
                <?php
                if (isset($_POST['simpan'])) {
                    mysqli_query($koneksi, "INSERT INTO siswa VALUES(NULL,
        '$_POST[NIS]','$_POST[nama_siswa]','$_POST[kelas]')");
                    echo "✅ Data siswa ditambahkan.";
                }

                if (isset($_POST['import'])) {
                    $file = $_FILES['file']['tmp_name'];
                    $handle = fopen($file, "r");
                    while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
                        mysqli_query($koneksi, "INSERT INTO siswa(NIS,nama_siswa,kelas)
        VALUES('$data[0]','$data[1]','$data[2]')");
                    }
                    fclose($handle);
                    echo "✅ Import berhasil.";
                }

                if (isset($_GET['hapus'])) {
                    mysqli_query($koneksi, "DELETE FROM siswa WHERE NIS='$_GET[hapus]'");
                    echo "<script>alert('Data dihapus');location='data_siswa.php';</script>";
                }
                ?>
            </div>

            <!-- TABLE -->
            <div class="table-card">
                <table>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                    <?php
                    $data = mysqli_query($koneksi, "SELECT * FROM siswa");
                    while ($s = mysqli_fetch_assoc($data)) {
                    ?>
                        <tr>
                            <td><?= $s['NIS'] ?></td>
                            <td><?= $s['nama_siswa'] ?></td>
                            <td><?= $s['kelas'] ?></td>
                            <td><a class="hapus" href="?hapus=<?= $s['NIS'] ?>">Hapus</a></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>

        </div>
    </div>

    <script>
        /* TOGGLE SIDEBAR */
        function toggleMenu() {
            document.getElementById("sidebar").classList.toggle("active");
        }

        /* AUTO CLOSE MOBILE */
        function closeOnMobile() {
            if (window.innerWidth < 768) {
                document.getElementById("sidebar").classList.remove("active");
            }
        }
    </script>

</body>

</html>