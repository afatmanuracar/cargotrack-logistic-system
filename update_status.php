<?php
session_start();
require_once 'includes/db_config.php';

// Yetki Kontrolü: Sadece adminler kargo durumunu güncelleyebilir
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Siber Güvenlik Uyarısı: Yetkisiz erişim denemesi!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $shipment_id = $_POST['shipment_id'];
    $new_status_id = $_POST['status_id'];

    // Veritabanında güncelleme algoritması (SQL UPDATE)
    $sql = "UPDATE shipments SET status_id = '$new_status_id' WHERE id = '$shipment_id'";

    if ($conn->query($sql) === TRUE) {
        // Başarılıysa admin paneline geri fırlat
        header("Location: admin_dashboard.php?updated=1");
        exit();
    } else {
        echo "Durum güncellenirken veritabanı hatası oluştu: " . $conn->error;
    }
}
?>