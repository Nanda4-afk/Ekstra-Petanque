<?php
// setup_database.php
$host = 'localhost';
$user = 'root';
$pass = 'Ananda94.';

// Connect to MySQL server
$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("<h2 style='color:red;'>❌ Gagal connect ke MySQL. Periksa XAMPP/WAMP.</h2>");
}

// Create database
$sql_db = "CREATE DATABASE IF NOT EXISTS ekstra_petanque 
           CHARACTER SET utf8mb4 
           COLLATE utf8mb4_general_ci";
           
if (mysqli_query($conn, $sql_db)) {
    echo "<h2 style='color:green;'>✅ Database 'ekstra_petanque' berhasil dibuat!</h2>";
    
    // Select database
    mysqli_select_db($conn, "ekstra_petanque");
    
    // Create table
    $sql_table = "CREATE TABLE IF NOT EXISTS pendaftaran (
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
    
    if (mysqli_query($conn, $sql_table)) {
        echo "<h3 style='color:green;'>✅ Tabel 'pendaftaran' berhasil dibuat!</h3>";
        echo "<p>Struktur tabel siap digunakan.</p>";
        
        // Test insert
        $test_sql = "INSERT INTO pendaftaran (nama, kelas, jurusan, nis, email, telepon, alasan) 
                     VALUES ('Test User', 'X', 'TKJ', '20240001', 'test@example.com', '081234567890', 'Testing database') 
                     ON DUPLICATE KEY UPDATE nama=VALUES(nama)";
        
        if (mysqli_query($conn, $test_sql)) {
            echo "<p style='color:blue;'>✅ Test data berhasil!</p>";
        }
        
    } else {
        echo "<h3 style='color:red;'>❌ Error buat tabel: " . mysqli_error($conn) . "</h3>";
    }
    
} else {
    echo "<h2 style='color:red;'>❌ Error buat database: " . mysqli_error($conn) . "</h2>";
}

echo "<hr>";
echo "<h4>📋 LINK WEBSITE:</h4>";
echo "<ul>";
echo "<li><a href='index.php'>🏠 Halaman Utama</a></li>";
echo "<li><a href='tentang.php'>📝 Halaman Pendaftaran</a></li>";
echo "</ul>";

echo "<h4>🔧 TROUBLESHOOTING:</h4>";
echo "<ol>";
echo "<li>Pastikan XAMPP/WAMP berjalan</li>";
echo "<li>MySQL service harus ON</li>";
echo "<li>Password MySQL: <strong>Ananda94.</strong></li>";
echo "<li>Username: <strong>root</strong></li>";
echo "</ol>";

mysqli_close($conn);
?>