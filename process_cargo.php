<?php
session_start();
require_once 'includes/db_config.php';

// Yetki Kontrolü: Sadece adminler kargo ekleyebilir
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Siber Güvenlik Uyarısı: Yetkisiz erişim denemesi!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $receiver_name = $_POST['receiver_name'];
    $receiver_email = $_POST['receiver_email'];
    $receiver_address = $_POST['receiver_address'];
    
    // Benzersiz rastgele kargo takip kodu algoritması
    $tracking_code = "CT-" . rand(100000, 999999);
    $sender_id = $_SESSION['user_id']; // Giriş yapan personelin ID'si
    $status_id = 1; // Varsayılan durum: Hazırlanıyor

    $sql = "INSERT INTO shipments (tracking_code, sender_id, receiver_name, receiver_email, receiver_address, status_id) 
            VALUES ('$tracking_code', '$sender_id', '$receiver_name', '$receiver_email', '$receiver_address', '$status_id')";

    if ($conn->query($sql) === TRUE) {
        // Başarılıysa admin paneline geri fırlat ve onay mesajı göster
        header("Location: admin_dashboard.php?success=1");
        exit();
    } else {
        echo "Kargo kaydedilirken veritabanı hatası oluştu: " . $conn->error;
    }
}
?>