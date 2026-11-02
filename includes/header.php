<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="مغسلة واكس برو للسيارات المتنقلة - نأتي إليك أينما كنت. خدمة غسيل سيارات متنقلة احترافية في منزلك أو مقر عملك.">
    <meta name="keywords" content="غسيل سيارات, متنقل, واكس, برو, مغسلة, سيارات">
    <meta name="author" content="Wax Pro">

    <!-- Open Graph -->
    <meta property="og:title" content="واكس برو - مغسلة سيارات متنقلة">
    <meta property="og:description" content="نأتي إليك أينما كنت - خدمة غسيل سيارات متنقلة احترافية">
    <meta property="og:type" content="website">

    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | واكس برو' : 'واكس برو - مغسلة سيارات متنقلة'; ?></title>

    <!-- Bootstrap 5 RTL CDN -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
          crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts: Tajawal -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
          rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo isset($cssPath) ? $cssPath : ''; ?>css/style.css">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo isset($basePath) ? $basePath : ''; ?>images/logo.png">
    <link rel="apple-touch-icon" href="<?php echo isset($basePath) ? $basePath : ''; ?>images/logo.png">
</head>
<body>

<!-- ======== NAVBAR ======== -->
<nav class="navbar navbar-expand-lg" aria-label="القائمة الرئيسية">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand" href="<?php echo isset($basePath) ? $basePath : ''; ?>index.php">
            <img src="<?php echo isset($basePath) ? $basePath : ''; ?>images/logo.png"
                 alt="Wax Pro Logo" class="navbar-logo-img"
                 onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.nextElementSibling.style.display='inline';">
            <span class="brand-icon" style="display:none;">🚗</span>
            <span class="navbar-brand-text">واكس <span class="brand-red">برو</span></span>
        </a>

        <!-- Hamburger -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="فتح القائمة">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo isset($basePath) ? $basePath : ''; ?>index.php">
                        <i class="bi bi-house-door me-1"></i>الرئيسية
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo isset($basePath) ? $basePath : ''; ?>services.php">
                        <i class="bi bi-stars me-1"></i>خدماتنا
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo isset($basePath) ? $basePath : ''; ?>booking.php">
                        <i class="bi bi-calendar-check me-1"></i>احجز موعد
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo isset($basePath) ? $basePath : ''; ?>contact.php">
                        <i class="bi bi-envelope me-1"></i>تواصل معنا
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo isset($basePath) ? $basePath : ''; ?>student.php">
                        <i class="bi bi-person-badge me-1"></i>المتدرب
                    </a>
                </li>
            </ul>

            <!-- CTA Button -->
            <a href="<?php echo isset($basePath) ? $basePath : ''; ?>booking.php"
               class="btn btn-book-nav">
                <i class="bi bi-whatsapp me-1"></i>احجز الآن
            </a>
        </div>

    </div>
</nav>
<!-- ======== END NAVBAR ======== -->
