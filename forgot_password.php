<?php
require_once 'includes/db_config.php';

$message = "";
$message_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $new_password = $_POST['new_password']; // Formdaki name='new_password' ile tam eşleşti!

    // SİBER GÜVENLİK KONTROLÜ 1: Güçlü Şifre Filtresi (Regex)
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{6,}$/', $new_password)) {
        $message = "Siber Güvenlik Uyarısı: Şifreniz çok zayıf! En az 6 karakter olmalı, en az bir büyük harf, bir küçük harf ve bir rakam içermelidir.";
        $message_class = "alert-danger";
    } else {
        // Güvenlik Doğrulaması: Bu e-posta ve kullanıcı adı veritabanında eşleşiyor mu?
        $check_sql = "SELECT id FROM users WHERE LOWER(email) = LOWER('$email') AND LOWER(username) = LOWER('$username') AND is_active = 1";
        $check_res = $conn->query($check_sql);

        if ($check_res && $check_res->num_rows > 0) {
            // Eşleşme başarılı! Yeni şifreyi Bcrypt ile kriptoluyoruz
            $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
            
            // Veritabanında şifreyi güncelleme
            $update_sql = "UPDATE users SET password = '$hashed_password' WHERE LOWER(email) = LOWER('$email')";
            
            if ($conn->query($update_sql) === TRUE) {
                $message = "Şifreniz siber güvenlik duvarı korumasında başarıyla sıfırlandı! <a href='login.php' class='alert-link fw-bold text-decoration-underline'>Giriş Yapabilirsiniz.</a>";
                $message_class = "alert-success";
            } else {
                $message = "Veritabanı güncelleme hatası: " . $conn->error;
                $message_class = "alert-danger";
            }
        } else {
            // Güvenlik Filtresi: Bilgiler uyuşmuyorsa siber korsanlara detay vermemek için genel bir hata dönüyoruz
            $message = "Güvenlik Doğrulaması Başarısız: Girilen bilgiler sistemdeki aktif kayıtlarla uyuşmuyor!";
            $message_class = "alert-danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>CargoTrack | Şifre Sıfırlama Geçidi</title>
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
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="d-flex align-items-center">

<div class="container" style="max-width: 480px;">
    <div class="card glass-card shadow-lg p-4 m-2">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-danger"><i class="fa-solid fa-shield-halved me-2"></i>Şifre Yenileme</h3>
            <p class="text-muted small">CargoTrack Güvenli Kimlik Doğrulama</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert <?php echo $message_class; ?> shadow-sm small fw-semibold p-3" role="alert">
                <i class="fa-solid <?php echo ($message_class == 'alert-danger') ? 'fa-triangle-exclamation' : 'fa-circle-check'; ?> me-1"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="forgot_password.php">
            <div class="mb-3">
                <label class="form-label fw-semibold small text-dark">Sistemde Kayıtlı E-posta:</label>
                <input type="email" name="email" class="form-control" required placeholder="ornek@kargo.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small text-dark">Güvenlik Doğrulaması (Adınız Soyadınız):</label>
                <input type="text" name="username" class="form-control" required placeholder="Kayıt olduğunuz ismi tam yazınız" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small text-dark">Yeni Güvenli Şifre:</label>
                <input type="password" name="new_password" class="form-control" required placeholder="••••••">
                <div class="form-text text-muted" style="font-size: 0.72rem; line-height: 1.2; margin-top: 5px;">Şifre en az 6 karakter olmalı; büyük harf, küçük harf ve rakam içermelidir.</div>
            </div>
            <button type="submit" class="btn btn-danger w-100 p-2.5 fw-bold shadow-sm mt-2">
                <i class="fa-solid fa-key me-1"></i> Şifremi Güvenle Güncelle
            </button>
        </form>

        <div class="text-center mt-3 border-top pt-3">
            <a href="login.php" class="text-decoration-none fw-bold small"><i class="fa-solid fa-arrow-left me-1"></i> Giriş Ekranına Dön</a>
        </div>
    </div>
</div>

</body>
</html>