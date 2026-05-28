<?php
// Database Configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'ekstra_petanque';

// Create connection
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$koneksi) {
    // Try to create database if it doesn't exist
    $server_conn = mysqli_connect($host, $user, $pass);
    if ($server_conn) {
        mysqli_query($server_conn, "CREATE DATABASE IF NOT EXISTS $db 
                    CHARACTER SET utf8mb4 
                    COLLATE utf8mb4_general_ci");
        
        $koneksi = mysqli_connect($host, $user, $pass, $db);
        
        if ($koneksi) {
            // Create table if doesn't exist
            $sql = "CREATE TABLE IF NOT EXISTS pendaftaran (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nama VARCHAR(100) NOT NULL,
                kelas VARCHAR(10) NOT NULL,
                jurusan VARCHAR(50) NOT NULL,
                nis VARCHAR(20) NOT NULL UNIQUE,
                email VARCHAR(100) NOT NULL,
                telepon VARCHAR(20) NOT NULL,
                pengalaman TEXT,
                alasan TEXT NOT NULL,
                tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            mysqli_query($koneksi, $sql);
        }
    }
}

// Set charset
if ($koneksi) {
    mysqli_set_charset($koneksi, "utf8");
} else {
    die("<h2 style='color:red; padding:20px; text-align:center;'>
        ❌ Database Connection Failed!<br><br>
        Please check:<br>
        1. Database configuration in config.php<br>
        2. MySQL service is running<br>
        3. Database 'ekstra_petanque' exists
        </h2>");
}
?>