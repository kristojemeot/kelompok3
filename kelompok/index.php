<?php
// 1. Panggil file koneksi
include "test_koneksi.php";

// 2. Jalankan Query untuk mengambil data dari tabel 'kelompok'
$ambil_data = mysqli_query($koneksi, "SELECT * FROM kelompok");

// 3. Tampilkan data (Contoh sederhana)
while ($data = mysqli_fetch_array($ambil_data)) {
    // Ganti 'nama_kolom' dengan nama kolom asli di tabel kamu (misal: nama, nim, dll)
    echo $data['id,nim,nama,kelas,uas'] . "<br>"; 
}
?>