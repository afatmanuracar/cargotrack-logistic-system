<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Eğer kullanıcı bir dile tıkladıysa onu session'a kaydet
if (isset($_GET['set_lang'])) {
    $_SESSION['sys_lang'] = $_GET['set_lang'];
    // Sayfayı yenileyerek URL'deki çirkin parametreyi temizle
    $clean_url = strtok($_SERVER['REQUEST_URI'], '?');
    header("Location: " . $clean_url);
    exit();
}

// Varsayılan dil Türkçe olsun
$current_lang = isset($_SESSION['sys_lang']) ? $_SESSION['sys_lang'] : 'tr';

// İlgili dil dosyasını sisteme dahil et
if ($current_lang == 'en') {
    require_once 'languages/en.php';
} else {
    require_once 'languages/tr.php';
}
?>