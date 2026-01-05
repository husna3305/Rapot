<?php
include 'config/koneksi.php';

mysqli_query($koneksi,"INSERT INTO nilai VALUES(
    null,
    '$_POST[siswa]',
    '$_POST[mapel]',
    '$_POST[nilai]'
)");

header("location:input_nilai.php");
