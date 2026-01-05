<?php
session_start();
include 'config/koneksi.php';

$error = "";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $q = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$user' AND password='$pass'");
    $data = mysqli_fetch_assoc($q);

    if ($data) {
        $_SESSION['login'] = true;
        $_SESSION['role'] = $data['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login Rapot</title>
    <link rel="stylesheet" href="css/login.css">
</head>

<body>

    <div class="login-box">
        <h3>Login Rapot</h3>

        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <button name="login">LOGIN</button>
        </form>
    </div>

</body>

</html>