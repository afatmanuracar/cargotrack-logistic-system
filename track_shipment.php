<?php
require_once 'includes/db_config.php';

$shipment = null;
$error_message = "";

if (isset($_GET['code'])) {
    // SQL Injection siber saldırılarını önlemek için temizleme filtresi
    $tracking_code = mysqli_real_escape_string($conn, trim($_GET['code']));

    // Kargo bilgilerini ve durumunu getiren ilişkisel SQL sorgusu
    $sql = "SELECT s.*, st.status_name FROM shipments s 
            JOIN shipment_status st ON s.status_id = st.id 
            WHERE s.tracking_code = '$tracking_code'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $shipment = $result->fetch_assoc();
    } else {
        $error_message = "Girilen takip koduna ait bir kargo bulunamadı! Lütfen kodu kontrol edip tekrar deneyiniz.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>CargoTrack | Hızlı Kargo Sorgulama</title>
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

<div class="container" style="max-width: 600px;">
    <div class="card glass-card shadow-lg p-4 m-2">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary"><i class="fa-solid fa-magnifying-glass-location me-2"></i>Hızlı Kargo Takibi</h3>
            <p class="text-muted small">Hesap açmadan kargonuzun nerede olduğunu anında öğrenin.</p>
        </div>

        <form method="GET" action="track_shipment.php" class="mb-4">
            <div class="input-group">
                <input type="text" name="code" class="form-control form-control-lg fw-bold text-uppercase text-center text-primary" placeholder="Örn: CT-123456" required value="<?php echo isset($_GET['code']) ? htmlspecialchars($_GET['code']) : ''; ?>">
                <button type="submit" class="btn btn-primary px-4 fw-bold">Sorgula</button>
            </div>
        </form>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger text-center shadow-sm fw-semibold small"><i class="fa-solid fa-circle-xmark me-2"></i><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if ($shipment): ?>
            <div class="card border-0 bg-light p-3 rounded-3 shadow-sm">
                <div class="text-center mb-3">
                    <span class="text-muted small d-block">Mevcut Durum</span>
                    <?php
                    $badge_color = "bg-secondary text-white";
                    if($shipment['status_id'] == 1) $badge_color = "bg-info text-dark";
                    if($shipment['status_id'] == 2) $badge_color = "bg-warning text-dark";
                    if($shipment['status_id'] == 3) $badge_color = "bg-primary text-white";
                    if($shipment['status_id'] == 4) $badge_color = "bg-success text-white";
                    ?>
                    <span class="badge <?php echo $badge_color; ?> px-4 py-2 fs-5 shadow-sm mt-1"><?php echo $shipment['status_name']; ?></span>
                </div>

                <div class="row g-2 small border-top pt-3">
                    <div class="col-6 text-muted">Takip Kodu:</div>
                    <div class="col-6 text-end fw-bold text-primary"><?php echo $shipment['tracking_code']; ?></div>
                    
                    <div class="col-6 text-muted">Alıcı Ünvan:</div>
                    <div class="col-6 text-end fw-bold"><?php echo $shipment['receiver_name']; ?></div>
                    
                    <div class="col-6 text-muted">Teslimat Adresi:</div>
                    <div class="col-6 text-end text-muted"><?php echo $shipment['receiver_address']; ?></div>
                    
                    <div class="col-6 text-muted">Kayıt Tarihi:</div>
                    <div class="col-6 text-end text-muted"><?php echo $shipment['created_at']; ?></div>
                </div>
            </div>
        <?php endif; ?>

        <div class="text-center mt-3 border-top pt-3">
            <a href="index.php" class="text-decoration-none fw-bold small"><i class="fa-solid fa-arrow-left me-1"></i> Ana Sayfaya Dön</a>
        </div>
    </div>
</div>

</body>
</html>