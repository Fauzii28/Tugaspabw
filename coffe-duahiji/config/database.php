<?php
$host = "localhost";
$user = "root"; // Sesuaikan jika beda
$pass = "";     // Sesuaikan jika beda
$db   = "db_coffeeduahiji";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>