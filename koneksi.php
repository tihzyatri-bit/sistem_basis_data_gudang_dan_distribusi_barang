<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_data_gudang";

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>