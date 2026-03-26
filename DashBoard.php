<!-- Nama= Hizkia Leandra Putra Sadewa
NIM= 255150407111044
Kelas= C Jurusan= SI -->

<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: LoginPertama.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="DashBoard.Css">
</head>
<body>

    <div class="dashboard-container">
        <h2>Berhasil Masuk!</h2>
        <p>Selamat datang, <strong><?php echo $_SESSION['username']; ?></strong></p>
        <a href="LogoutPertama.php" class="btn-logout">Log Out</a>
    </div>

</body>
</html>