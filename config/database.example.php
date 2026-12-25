<?php
/**
 * SIPINJAM - Template Koneksi Database (MySQLi)
 * Salin file ini menjadi config/database.php lalu sesuaikan kredensial lokal/hosting.
 */

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'sipinjam';
$dbPort = 3306;

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);

if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
