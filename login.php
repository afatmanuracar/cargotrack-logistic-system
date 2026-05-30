<?php
session_start();
require_once 'includes/db_config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // SİBER GÜVENLİK KONTROLÜ: Sadece e-posta değil, hesabın silinip silinmediğini de (is_active = 1) kontrol ediyoruz
    $sql = "SELECT * FROM users WHERE LOWER(email) = LOWER('$email') AND is_active = 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // KRİPTOLU ŞİFRE DOĞRULAMA (Bcrypt Verification)
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            // Kullanıcı rolüne göre dinamik panel yönlendirmesi
            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: customer_dashboard.php");
            }
            exit();
        } else {
            // Şifre yanlışsa ekrana şık bir Şifremi Unuttum linki çıkartıyoruz
            $error = "Girdiğiniz şifre hatalı! <a href='forgot_password.php' class='alert-link text-decoration-underline'>Şifremi Unuttum?</a>";
        }
    } else {
        $error = "Bu e-posta adresine ait aktif bir kullanıcı bulunamadı!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>CargoTrack | Kullanıcı Girişi</title>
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

<div class="container" style="max-width: 450px;">
    <div class="card glass-card shadow-lg p-4 m-2">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary"><i class="fa-solid fa-right-to-bracket me-2"></i>Sisteme Giriş</h3>
            <p class="text-muted small">CargoTrack Güvenli Erişim Geçidi</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger p-3 text-center small shadow-sm fw-semibold" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-1"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label class="form-label fw-semibold">E-posta Adresi:</label>
                <input type="email" name="email" class="form-control" required placeholder="ornek@kargo.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Şifre:</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••">
            </div>
            <button type="submit" class="btn btn-primary w-100 p-2.5 fw-bold shadow-sm">Giriş Yap</button>
        </form>

        <div class="text-center mt-3 border-top pt-3">
            <span class="text-muted">Henüz hesabınız yok mu?</span> <a href="register.php" class="fw-bold text-decoration-none">Kayıt Ol</a>
        </div>
    </div>
</div>

</body>
</html>