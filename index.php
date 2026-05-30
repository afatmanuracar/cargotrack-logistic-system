<?php require_once 'includes/lang_manager.php'; ?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['title']; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(rgba(15, 23, 42, 0.75), rgba(15, 23, 42, 0.85)), 
                        url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=1920') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3) !important;
        }
        .btn-custom-primary {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            color: white; border: none; transition: all 0.3s ease;
        }
        .btn-custom-primary:hover {
            background: linear-gradient(135deg, #0a58ca, #084298); color: white; transform: scale(1.02);
        }
        .btn-custom-outline {
            border: 2px solid #6c757d; color: #495057; font-weight: 600; transition: all 0.3s ease;
        }
        .btn-custom-outline:hover {
            background-color: #6c757d; color: white; transform: scale(1.02);
        }
        .brand-logo {
            font-size: 3.5rem; font-weight: 800; letter-spacing: -1px;
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .lang-switcher { position: absolute; top: 20px; right: 20px; z-index: 1000; }
    </style>
</head>
<body class="d-flex align-items-center">

<div class="lang-switcher bg-white p-2 rounded shadow-sm">
    <a href="?set_lang=tr" class="btn btn-sm <?php echo $current_lang == 'tr' ? 'btn-primary fw-bold' : 'btn-light'; ?>">TR</a>
    <a href="?set_lang=en" class="btn btn-sm <?php echo $current_lang == 'en' ? 'btn-primary fw-bold' : 'btn-light'; ?>">EN</a>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 text-center">
            
            <div class="card glass-card shadow p-5 m-3">
                <div class="mb-4">
                    <div class="display-4 text-primary mb-2">
                        <i class="fa-solid fa-boxes-packing fa-bounce" style="--fa-animation-duration: 3s;"></i>
                    </div>
                    <h1 class="brand-logo mb-1">CargoTrack</h1>
                    <div class="badge bg-light text-dark border px-3 py-2 text-uppercase fw-bold">v2.0 International</div>
                </div>

                <p class="text-secondary px-3 mb-5">
                    <?php echo $lang['desc']; ?>
                </p>
                
                <div class="d-grid gap-3 px-3">
                    <a href="track_shipment.php" class="btn btn-custom-outline btn-lg p-3 d-flex align-items-center justify-content-center gap-3">
                        <?php echo $lang['btn_track']; ?>
                    </a>
                    <a href="login.php" class="btn btn-custom-primary btn-lg p-3 shadow-sm d-flex align-items-center justify-content-center gap-3 fw-bold">
                        <?php echo $lang['btn_login']; ?>
                    </a>
                </div>
                
                <div class="mt-5 pt-3 border-top text-muted small d-flex justify-content-between align-items-center px-3">
                    <span><i class="fa-solid fa-graduation-cap me-1"></i> <?php echo $lang['footer_project']; ?></span>
                    <span><?php echo $lang['footer_dev']; ?> <strong class="text-dark">Fatma Nur</strong></span>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>