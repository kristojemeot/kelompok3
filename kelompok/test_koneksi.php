<?php
// Tulis variabelnya di ATAS fungsi mysqli_connect dalam file yang sama
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db"; // Sesuai gambar phpMyAdmin kamu, nama DB-nya adalah 'db'

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
    echo "Koneksi Berhasil Terhubung!";
}
?>