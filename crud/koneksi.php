<?php
$servername = "localhost"; // nama server, biasanya "localhost"
$username = "root";        // nama pengguna mysql
$password = "";            // kata sandi mysql (kosong jika default)
$dbname = "db_kampus";  // nama database yang ingin digunakan

// membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// mengecek koneksi
if ($conn->connect_error) {
    die ("koneksi gagal:"  . mysqli_connect_error());
}
echo "koneksi berhasil!";
?>
