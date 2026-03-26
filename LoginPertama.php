<!-- Nama= Hizkia Leandra Putra Sadewa
NIM= 255150407111044
Kelas= C Jurusan= SI -->


<?php
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("location: DashBoard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === "admin123" && $password === "admin123") {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("location: DashBoard.php");
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <link rel="stylesheet" href="LoginPertama.Css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

    <div class="login-container">
        <h2>Login</h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger" style="font-size: 12px; padding: 5px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="LoginPertama.php" method="POST">
            <input type="text" name="username" placeholder="Nama Pengguna" required>
            <input type="password" name="password" placeholder="Kata Sandi" required>
            <button type="submit">Masuk</button>
        </form>
        <a href="#" class="link">Lupa Kata Sandi?</a>
        <a href="#" class="link">Belum punya akun? Daftar</a>
    </div>

</body>
</html>