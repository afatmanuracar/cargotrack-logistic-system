<?php
require_once 'includes/db_config.php';

$message = "";
$message_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // SİBER GÜVENLİK KONTROLÜ 1: Güçlü Şifre Filtresi (Regex)
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{6,}$/', $password)) {
        $message = "Siber Güvenlik Uyarısı: Şifreniz çok zayıf! En az 6 karakter olmalı, en az bir büyük harf, bir küçük harf ve bir rakam içermelidir.";
        $message_class = "alert-danger";
    } else {
        // AKILLI SONTROL: E-posta sistemde var mı ve aktif mi?
        $check_sql = "SELECT id, is_active FROM users WHERE LOWER(email) = LOWER('$email')";
        $check_res = $conn->query($check_sql);

        if ($check_res->num_rows > 0) {
            $existing_user = $check_res->fetch_assoc();
            
            if ($existing_user['is_active'] == 1) {
                // Senaryo A: Kullanıcı sistemde zaten var ve aktif!
                $message = "Bu e-posta adresi zaten aktif bir kullanıcı tarafından kullanılmaktadır!";
                $message_class = "alert-danger";
            } else {
                // Senaryo B: Kullanıcı daha önce hesabını silmiş (is_active = 0). 
                // Hesabı yeni bilgilerle ve şifreyle yeniden canlandırıyoruz (Re-activate)
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $user_id = $existing_user['id'];
                
                $update_sql = "UPDATE users SET username = '$username', password = '$hashed_password', role = '$role', is_active = 1 WHERE id = '$user_id'";
                
                if ($conn->query($update_sql) === TRUE) {
                    $message = "Daha önce silinmiş olan hesabınız yeni bilgilerinizle başarıyla yeniden aktifleştirildi! Giriş yapabilirsiniz.";
                    $message_class = "alert-success";
                } else {
                    $message = "Hesap aktifleştirilirken hata oluştu: " . $conn->error;
                    $message_class = "alert-danger";
                }
            }
        } else {
            // Senaryo C: Bu e-posta veritabanında hiç yok, yepyeni temiz kayıt!
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $sql = "INSERT INTO users (username, email, password, role, is_active) VALUES ('$username', '$email', '$hashed_password', '$role', 1)";
            
            if ($conn->query($sql) === TRUE) {
                $message = "Hesabınız siber güvenlik standartlarına uygun olarak başarıyla oluşturuldu! Giriş yapabilirsiniz.";
                $message_class = "alert-success";
            } else {
                $message = "Hata oluştu: " . $conn->error;
                $message_class = "alert-danger";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>CargoTrack | Kayıt Ol</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.95)), 
                        url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=1920') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
        }
    </style>
</head>
<body class="d-flex align-items-center">

<div class="container" style="max-width: 500px;">
    <div class="card glass-card shadow-lg p-4 m-2">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary"><i class="fa-solid fa-user-plus me-2"></i>Sisteme Kayıt Ol</h3>
            <p class="text-muted small">CargoTrack Kurumsal Otomasyon Ağı</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert <?php echo $message_class; ?> shadow-sm small fw-semibold"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fa-solid fa-id-card me-1"></i> Ad Soyad / Ünvan:</label>
                <input type="text" name="username" class="form-control" required placeholder="Örn: Fatma Nur">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fa-solid fa-envelope me-1"></i> E-posta Adresi:</label>
                <input type="email" name="email" class="form-control" required placeholder="ornek@kargo.com">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fa-solid fa-lock me-1"></i> Güvenli Şifre:</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••">
                <div class="form-text text-muted small" style="font-size: 0.75rem;">Şifre en az 6 karakter olmalı, büyük/küçük harf ve rakam içermelidir.</div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fa-solid fa-users-gear me-1"></i> Sistem Rolü:</label>
                <select name="role" class="form-select" required>
                    <option value="customer">Müşteri / Alıcı (Sorgulama Paneli)</option>
                    <option value="admin">Personel / Yönetici (Admin Paneli)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100 p-2.5 fw-bold shadow-sm">Hesap Oluştur</button>
        </form>

        <div class="text-center mt-3 border-top pt-3">
            <span class="text-muted">Zaten hesabınız var mı?</span> <a href="login.php" class="fw-bold text-decoration-none">Giriş Yap</a>
        </div>
    </div>
</div>

</body>
</html>