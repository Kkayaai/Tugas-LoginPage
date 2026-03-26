<!-- Nama= Hizkia Leandra Putra Sadewa
NIM= 255150407111044
Kelas= C Jurusan= SI -->

<?php
session_start();

$_SESSION = array();

session_destroy();

header("location: LoginPertama.php");
exit;
?>