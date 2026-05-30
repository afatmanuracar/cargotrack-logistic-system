<?php
session_start();
require_once 'includes/db_config.php';

// Güvenlik Kontrolü: Giriş yoksa ya da rol müşteri değilse login'e şutla
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

// HESAP SİLME MOTORU (SOFT DELETE)
if (isset($_POST['delete_my_account'])) {
    $user_id = $_SESSION['user_id'];
    
    // Veritabanından fiziksel olarak VERİ SİLMİYOR, pasife (0) alıyoruz! (Veri Bütünlüğü İlkesi)
    $delete_sql = "UPDATE users SET is_active = 0 WHERE id = '$user_id'";
    
    if ($conn->query($delete_sql) === TRUE) {
        // Oturumu tamamen temizle ve güvenle kapat
        $_SESSION = array();
        session_destroy();
        header("Location: index.php?account_deleted=1");
        exit();
    }
}

$customer_email = $_SESSION['email'];

// Kargoları çekme sorgusu (Alıcı e-posta eşleşmesine göre)
$sql = "SELECT s.tracking_code, s.receiver_name, s.receiver_address, s.status_id, st.status_name, s.created_at 
        FROM shipments s 
        JOIN shipment_status st ON s.status_id = st.id 
        WHERE s.receiver_email = '$customer_email'
        ORDER BY s.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>CargoTrack | Müşteri Takip Paneli</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .timeline-steps { display: flex; justify-content: center; flex-wrap: wrap; }
        .timeline-steps .timeline-step { align-items: center; display: flex; flex-direction: column; position: relative; margin: 1rem; }
        @media (min-width: 768px) {
            .timeline-steps .timeline-step:not(:last-child):after {
                content: ""; display: block; border-top: 3px dashed #dee2e6; width: 100%; position: absolute; left: 70%; top: 26px; z-index: 1;
            }
            .timeline-steps .timeline-step:not(:last-child).step-active:after { border-top: 3px solid #0d6efd; }
        }
        .timeline-steps .timeline-content { width: 100px; text-align: center; }
        .timeline-steps .timeline-content .inner-circle {
            border-radius: 50%; width: 54px; height: 54px; display: flex; align-items: center; justify-content: center; background-color: #dee2e6; color: #6c757d; margin: 0 auto; position: relative; z-index: 2; transition: all 0.3s ease;
        }
        .step-active .inner-circle { background-color: #0d6efd !important; color: white !important; box-shadow: 0 0 15px rgba(13, 110, 253, 0.5); }
        .step-complete .inner-circle { background-color: #198754 !important; color: white !important; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold"><i class="fa-solid fa-box-open me-2"></i>CargoTrack Müşteri Paneli</span>
        <div class="d-flex align-items-center">
            <span class="text-white small me-3">Müşteri: <strong><?php echo $_SESSION['username']; ?></strong></span>
            <a href="logout.php" class="text-warning fw-bold text-decoration-none small me-3"><i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap</a>
            
            <form method="POST" action="customer_dashboard.php" class="d-inline" onsubmit="return confirm('Hesabınızı silmek istediğinize emin misiniz? Bu işlem geri alınamaz ancak geçmiş kargo kayıtlarınız sistemde güvenle saklanacaktır.');">
                <button type="submit" name="delete_my_account" class="btn btn-danger btn-sm fw-bold"><i class="fa-solid fa-user-slash"></i> Hesabımı Sil</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <h4 class="fw-bold text-secondary mb-4"><i class="fa-solid fa-folder-open me-2"></i>Adınıza Kayıtlı Kargo Hareketleri</h4>

    <?php
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $current_status = $row['status_id'];
            ?>
            <div class="card shadow-sm border-0 mb-4 p-4 rounded-3 bg-white">
                <div class="row align-items-center mb-4 border-bottom pb-3">
                    <div class="col-md-4">
                        <span class="text-muted small">Takip Numarası</span>
                        <h5 class="fw-bold text-primary mb-0"><?php echo $row['tracking_code']; ?></h5>
                    </div>
                    <div class="col-md-4">
                        <span class="text-muted small">Alıcı</span>
                        <h6 class="fw-bold mb-0"><?php echo $row['receiver_name']; ?></h6>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <span class="text-muted small">Teslimat Adresi</span>
                        <p class="small text-truncate mb-0" title="<?php echo $row['receiver_address']; ?>"><?php echo $row['receiver_address']; ?></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="timeline-steps">
                            
                            <div class="timeline-step <?php echo $current_status >= 1 ? ($current_status == 1 ? 'step-active' : 'step-complete') : ''; ?>">
                                <div class="timeline-content">
                                    <div class="inner-circle"><i class="fa-solid fa-boxes-packing fs-5"></i></div>
                                    <p class="small fw-bold mt-2 mb-0">Hazırlanıyor</p>
                                </div>
                            </div>

                            <div class="timeline-step <?php echo $current_status >= 2 ? ($current_status == 2 ? 'step-active' : 'step-complete') : ''; ?>">
                                <div class="timeline-content">
                                    <div class="inner-circle"><i class="fa-solid fa-truck-fast fs-5"></i></div>
                                    <p class="small fw-bold mt-2 mb-0">Dağıtımda</p>
                                </div>
                            </div>

                            <div class="timeline-step <?php echo $current_status >= 3 ? ($current_status == 3 ? 'step-active' : 'step-complete') : ''; ?>">
                                <div class="timeline-content">
                                    <div class="inner-circle"><i class="fa-solid fa-warehouse fs-5"></i></div>
                                    <p class="small fw-bold mt-2 mb-0">Şubede</p>
                                </div>
                            </div>

                            <div class="timeline-step <?php echo $current_status == 4 ? 'step-active' : ''; ?>">
                                <div class="timeline-content">
                                    <div class="inner-circle"><i class="fa-solid fa-circle-check fs-5"></i></div>
                                    <p class="small fw-bold mt-2 mb-0">Teslim Edildi</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<div class="alert alert-warning text-center p-5 rounded-3 shadow-sm"><i class="fa-solid fa-face-bounce me-2"></i>Sistemde adınıza tanımlanmış aktif bir kargo hareketi bulunamadı.</div>';
    }
    ?>
</div>

</body>
</html>