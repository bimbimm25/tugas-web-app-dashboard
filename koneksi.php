<?php
// FILE: koneksi.php — Koneksi ke database MySQL

// Langkah 1: Deklarasikan 4 variabel konfigurasi
$host     = "localhost";
$username = "root";
$password = "";
$database = "db_webapp";
$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
die("KONEKSI GAGAL: " . mysqli_connect_error());
}
?>