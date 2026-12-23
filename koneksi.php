<?php
$host = "localhost";
$user = "root";
$pass = ""; // Kosongkan jika menggunakan Laragon/XAMPP default
$db   = "tugas";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
