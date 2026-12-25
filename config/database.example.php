<?php
// contoh file koneksi database, salin jadi config/database.php di laptop masing-masing

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'sipinjam';
$dbPort = 3306;

// buka koneksi mysqli ke database sipinjam
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);

if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
