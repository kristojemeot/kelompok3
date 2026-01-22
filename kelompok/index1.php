<?php
// ================= KONEKSI DATABASE =================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kelompok";

$koneksi = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$koneksi) {
    die("Koneksi database GAGAL: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelompok Security Cloud</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            padding: 20px;
        }
        h2 {
            color: #2c3e50;
            text-align: center;
        }
        table {
            border-collapse: collapse;
            margin: 20px auto;
            width: 70%;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        th {
            background-color: #3498db;
            color: white;
            padding: 12px;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #d6eaf8;
        }
        .success {
            text-align:center;
            color:green;
            font-weight:bold;
        }
    </style>
</head>
<body>

<h2>Kelompok Security Pada Cloud</h2>

<?php
// ================= DATA KELOMPOK ARRAY =================
$kelompok = [
    "Krisyoforus Jemeot (21101165)",
    "Libertus Kelvin (2301010539)",
    "Ida I D. A. G. Ginosaputra (2201010415)",
    "Muhamad Satriawan (2201010219)",
    "Galang O. W. Syahputra (2301010265)"
];

// tampil tabel
echo "<table>";
echo "<tr><th>Nama Kelompok</th></tr>";

foreach ($kelompok as $k) {
    echo "<tr><td>$k</td></tr>";
}
echo "</table>";

?>

</body>
</html>
