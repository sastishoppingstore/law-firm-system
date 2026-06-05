<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../includes/Session.php';
}
Session::init();
require_once __DIR__ . '/../../includes/Language.php';

$lang = Language::current();
$dir = Language::direction();
$htmlLang = Language::htmlLang();
$isUrdu = Session::isUrdu();

// Get settings
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Settings.php';
$settings = new Settings();
$siteName = $isUrdu ? $settings->getSiteNameUrdu() : $settings->getSiteName();
$seo = $settings->getSEO();
?>
<!DOCTYPE html>
<html lang="<?php echo $htmlLang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo Security::xssClean($seo['meta_description']); ?>">
    <meta name="keywords" content="<?php echo Security::xssClean($seo['meta_keywords']); ?>">
    <title><?php echo isset($pageTitle) ? Security::xssClean($pageTitle) . ' - ' : ''; ?><?php echo Security::xssClean($settings->getSiteName()); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;600;700&family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <?php if ($isUrdu): ?>
    <link rel="stylesheet" href="/assets/css/urdu.css">
    <?php endif; ?>
    
    <style>
        :root {
            --primary-color: #1a365d;
            --secondary-color: #c9a227;
            --accent-color: #d4af37;
            --dark-color: #0f172a;
            --light-color: #f8f9fa;
            --gold-gradient: linear-gradient(135deg, #c9a227 0%, #d4af37 50%, #b8941f 100%);
        }
    </style>
</head>
<body class="lang-<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
    <!-- Top Bar -->
    <div class="top-bar" style="background: var(--primary-color); color: white; padding: 8px 0; font-size: 14px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span class="me-3"><i class="fas fa-phone-alt me-2"></i><?php echo $settings->get('contact_phone'); ?></span>
                    <span><i class="fas fa-envelope me-2"></i><?php echo $settings->get('contact_email'); ?></span>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="d-flex align-items-center justify-content-md-end gap-3">
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings->get('whatsapp_number')); ?>" target="_blank" class="text-white text-decoration-none">
                            <i class="fab fa-whatsapp me-1"></i> <?php echo Language::get('whatsapp_us'); ?>
                        </a>
                        <div class="lang-toggle">
                            <a href="/lang_switcher.php?lang=en" class="lang-btn <?php echo !$isUrdu ? 'active' : ''; ?>" title="English">EN</a>
                            <span class="text-white-50">|</span>
                            <a href="/lang_switcher.php?lang=ur" class="lang-btn <?php echo $isUrdu ? 'active' : ''; ?>" title="Urdu">اردو</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <div class="logo-icon me-2" style="width: 45px; height: 45px; background: var(--gold-gradient); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-balance-scale text-white"></i>
                </div>
                <div>
                    <h1 class="m-0" style="font-family: 'Playfair Display', serif; font-size: 22px; color: var(--primary-color); font-weight: 700;">
                        <?php echo $isUrdu ? $settings->getSiteNameUrdu() : $settings->getSiteName(); ?>
                    </h1>
                    <small class="text-muted" style="font-size: 11px;"><?php echo Language::get('hero_subtitle'); ?></small>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="/">
                            <i class="fas fa-home me-1"></i> <?php echo Language::get('home'); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>" href="/services.php">
                            <i class="fas fa-gavel me-1"></i> <?php echo Language::get('services'); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" href="/about.php">
                            <i class="fas fa-info-circle me-1"></i> <?php echo Language::get('about'); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" href="/contact.php">
                            <i class="fas fa-envelope me-1"></i> <?php echo Language::get('contact'); ?>
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a href="/appointment.php" class="btn btn-gold" style="background: var(--gold-gradient); color: white; border: none; padding: 10px 25px; border-radius: 25px; font-weight: 600;">
                            <i class="fas fa-calendar-check me-2"></i><?php echo Language::get('book_appointment'); ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
