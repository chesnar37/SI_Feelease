<?php
$host = "localhost";      // Server database
$user = "root";           // Username default XAMPP
$pass = "";               // Password default XAMPP kosong
$db   = "feelease"; // Nama database kamu

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>
