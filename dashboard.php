<?php
session_start();

// Jika belum login, arahkan ke login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Web Rapot</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>

    <div class="container">
        <h2>Dashboard Web Rapot</h2>

        <ul>
            <li><a href="data_siswa.php">Data Siswa</a></li>
            <li><a href="nilai.php">Input Nilai</a></li>
            <li><a href="rapot.php">Lihat Rapot</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

</body>

</html>