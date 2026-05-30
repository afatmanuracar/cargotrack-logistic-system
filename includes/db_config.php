<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cargo_db"; // Veritabanı adı orijinal haline (cargo_db) getirildi

// Veritabanı Bağlantısı (MySQLi)
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantı Kontrolü
if ($conn->connect_error) {
    die("Veritabanı bağlantısı başarısız: " . $conn->connect_error);
}

// Türkçe ve uluslararası karakterlerin hatasız görünmesi için dil standardı
$conn->set_charset("utf8mb4");
?>