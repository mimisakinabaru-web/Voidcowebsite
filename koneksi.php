<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_voidco"; // <--- Sesuaikan nama ini dengan yang ada di phpMyAdmin

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi sistem gagal: " . mysqli_connect_error());
}
?>
