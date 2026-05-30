<?php
session_start();
require_once 'includes/db_config.php';

// Güvenlik Kontrolü: Giriş yapılmamışsa veya rol admin değilse login'e at
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";
$message_class = "";

// KARGO EKLEME MOTORU
if (isset($_POST['add_shipment'])) {
    $receiver_name = $_POST['receiver_name'];
    $receiver_email = $_POST['receiver_email'];
    $receiver_address = $_POST['receiver_address'];
    
    // Benzersiz ve çakışma ihtimali düşük Rastgele Kargo Kodu Üretim Algoritması
    $tracking_code = "CT-" . rand(100000, 999999);
    $status_id = 1; // Varsayılan: Hazırlanıyor

    $sql = "INSERT INTO shipments (tracking_code, receiver_name, receiver_email, receiver_address, status_id) 
            VALUES ('$tracking_code', '$receiver_name', '$receiver_email', '$receiver_address', '$status_id')";
    
    if ($conn->query($sql) === TRUE) {
        $message = "Kargo başarıyla sisteme eklendi! Takip Kodu: <strong>$tracking_code</strong>";
        $message_class = "alert-success";
    } else {
        $message = "Hata oluştu: " . $conn->error;
        $message_class = "alert-danger";
    }
}

// DURUM GÜNCELLEME MOTORU
if (isset($_POST['update_status'])) {
    $shipment_id = $_POST['shipment_id'];
    $new_status = $_POST['status_id'];

    $sql = "UPDATE shipments SET status_id = '$new_status' WHERE id = '$shipment_id'";
    if ($conn->query($sql) === TRUE) {
        $message = "Kargo durumu başarıyla güncellendi.";
        $message_class = "alert-success";
    } else {
        $message = "Güncelleme hatası: " . $conn->error;
        $message_class = "alert-danger";
    }
}

// KARGOLARI LİSTELEME SORGUSU (Hesabı silinen kullanıcıların kargolarını kesinlikle gizler)
$sql = "SELECT s.*, st.status_name 
        FROM shipments s 
        JOIN shipment_status st ON s.status_id = st.id 
        JOIN users u ON LOWER(trim(s.receiver_email)) = LOWER(trim(u.email))
        WHERE u.is_active = 1
        ORDER BY s.created_at DESC";
$result = $conn->query($sql);

// Durum listesini açılır menü (dropdown) için çekiyoruz
$status_options = $conn->query("SELECT * FROM shipment_status");
$statuses = [];
if ($status_options && $status_options->num_rows > 0) {
    while($st = $status_options->fetch_assoc()) {
        $statuses[] = $st;
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>CargoTrack | Admin Yönetim Paneli</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold"><i class="fa-solid fa-screwdriver-wrench me-2"></i>CargoTrack Yönetim Merkezi</span>
        <span class="text-white small">Yönetici: <strong><?php echo $_SESSION['username']; ?></strong> | <a href="logout.php" class="text-warning fw-bold text-decoration-none"><i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap</a></span>
    </div>
</nav>

<div class="container mb-5">
    
    <?php if(!empty($message)): ?>
        <div class="alert <?php echo $message_class; ?> alert-dismissible fade show shadow-sm" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-primary text-white fw-bold py-3">
                    <i class="fa-solid fa-square-plus me-2"></i> Yeni Gönderi Kaydı
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="admin_dashboard.php">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Alıcı Adı Soyadı</label>
                            <input type="text" name="receiver_name" class="form-control" placeholder="Örn: Ahmet Yılmaz" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Alıcı E-Posta (Sistemde kayıtlı olmalı)</label>
                            <input type="email" name="receiver_email" class="form-control" placeholder="ahmet@mail.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Teslimat Adresi</label>
                            <textarea name="receiver_address" class="form-control" rows="3" placeholder="Açık adres yazınız..." required></textarea>
                        </div>
                        <button type="submit" name="add_shipment" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                            <i class="fa-solid fa-truck-ramp-box me-2"></i>Kargoyu Sisteme İşle
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-dark text-white fw-bold py-3">
                    <i class="fa-solid fa-list-check me-2"></i> Aktif Gönderi Listesi ve Durum Yönetimi
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Takip Kodu</th>
                                    <th>Alıcı / Adres</th>
                                    <th>Mevcut Durum</th>
                                    <th class="text-center">Durumu Güncelle</th>
                                    <th class="text-center">Barkod Fişi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($result && $result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        $badge_class = "bg-secondary";
                                        if($row['status_id'] == 1) $badge_class = "bg-info text-dark";
                                        if($row['status_id'] == 2) $badge_class = "bg-warning text-dark";
                                        if($row['status_id'] == 3) $badge_class = "bg-primary";
                                        if($row['status_id'] == 4) $badge_class = "bg-success";

                                        $safe_address = htmlspecialchars($row['receiver_address'], ENT_QUOTES, 'UTF-8');
                                        $safe_name = htmlspecialchars($row['receiver_name'], ENT_QUOTES, 'UTF-8');
                                        $safe_code = htmlspecialchars($row['tracking_code'], ENT_QUOTES, 'UTF-8');

                                        echo "<tr>
                                                <td class='fw-bold text-primary'>{$safe_code}</td>
                                                <td>
                                                    <div class='fw-bold'>{$safe_name}</div>
                                                    <div class='small text-muted text-truncate' style='max-width:200px;'>{$safe_address}</div>
                                                </td>
                                                <td><span class='badge $badge_class px-2 py-2 fs-6'>{$row['status_name']}</span></td>
                                                <td>
                                                    <form method='POST' action='admin_dashboard.php' class='d-flex gap-2 justify-content-center'>
                                                        <input type='hidden' name='shipment_id' value='{$row['id']}'>
                                                        <select name='status_id' class='form-select form-select-sm' style='width:120px;'>";
                                                        foreach($statuses as $st) {
                                                            $selected = ($st['id'] == $row['status_id']) ? 'selected' : '';
                                                            echo "<option value='{$st['id']}' $selected>{$st['status_name']}</option>";
                                                        }
                                        echo "          </select>
                                                        <button type='submit' name='update_status' class='btn btn-dark btn-sm'><i class='fa-solid fa-floppy-disk'></i></button>
                                                    </form>
                                                </td>
                                                <td class='text-center'>
                                                    <button onclick=\"yazdirKargo('{$safe_code}', '{$safe_name}', '{$safe_address}')\" class='btn btn-outline-dark btn-sm fw-bold'>
                                                        <i class='fa-solid fa-print me-1'></i> Yazdır
                                                    </button>
                                                </td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center p-5 text-muted'><i class='fa-solid fa-circle-exclamation me-2'></i>Sistemde kayıtlı veya aktif kullanıcıya ait kargo bulunamadı.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function yazdirKargo(kod, alici, adres) {
    var pencere = window.open('', '_blank', 'width=600,height=450');
    
    var icerik = '<html><head><title>Kargo Barkod Fişi - ' + kod + '</title>';
    icerik += '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">';
    icerik += '<style>';
    icerik += 'body { font-family: "Courier New", Courier, monospace; padding: 20px; background-color: #fff; }';
    icerik += '.barkod-box { border: 3px dashed #000; padding: 25px; border-radius: 10px; max-width: 500px; margin: 0 auto; }';
    icerik += '.barkod-cizgiler { letter-spacing: 6px; font-size: 2.3rem; font-weight: bold; text-align: center; background: #000; color: #fff; padding: 12px; margin: 15px 0; }';
    icerik += '</style></head><body>';
    icerik += '<div class="barkod-box text-center">';
    icerik += '<h4 class="fw-bold mb-1">📦 CARGOTRACK LOJİSTİK</h4>';
    icerik += '<small class="text-muted text-uppercase tracking-wider">Kurumsal Dağıtım ve Barkod Etiketi</small>';
    icerik += '<hr style="border-top: 2px solid #000;">';
    icerik += '<div class="barkod-cizgiler">||| | || |||| | |||</div>';
    icerik += '<h5 class="fw-bold text-primary tracking-wide">' + kod + '</h5>';
    icerik += '<hr style="border-top: 2px solid #000;">';
    icerik += '<div class="text-start ps-2 fs-6">';
    icerik += '<p class="mb-2"><strong>ALICI ADI:</strong> ' + alici + '</p>';
    icerik += '<p class="mb-0"><strong>TESLİMAT ADRESİ:</strong> ' + adres + '</p>';
    icerik += '</div>';
    icerik += '<hr style="border-top: 1px dashed #000;">';
    icerik += '<div class="d-flex justify-content-between text-muted small px-2">';
    icerik += '<span>Mühendislik Otomasyonu</span>';
    icerik += '<span>Tarih: ' + new Date().toLocaleDateString('tr-TR') + '</span>';
    icerik += '</div></div>';
    icerik += '<script>window.print(); window.onafterprint = function() { window.close(); };<\/script>';
    icerik += '</body></html>';
    
    pencere.document.write(icerik);
    pencere.document.close();
}
</script>
</body>
</html>