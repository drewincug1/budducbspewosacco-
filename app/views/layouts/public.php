<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($pageTitle ?? 'Home') ?> | <?= Security::e($_settings->info('name')) ?></title>
    <meta name="description" content="<?= Security::e($_settings->info('tagline')) ?> - Plot 11c Birch Avenue Masaka City, Uganda">
    <meta name="theme-color" content="#1a3a6e">
    <link rel="icon" href="<?= base_url ?>assets/img/favicon.ico">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= base_url ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="announcement-bar py-2">
    <div class="container d-flex justify-content-between align-items-center">
        <small class="d-none d-md-block"><i class="fas fa-phone me-2"></i><?= Security::e($_settings->info('phone')) ?> &nbsp;|&nbsp; <i class="fas fa-envelope me-2"></i><?= Security::e($_settings->info('email')) ?></small>
        <small class="d-md-none"><i class="fas fa-phone me-1"></i><?= Security::e($_settings->info('phone')) ?></small>
        <div class="lang-switcher">
            <a href="?lang=en<?= isset($_GET['p']) ? '&p='.$_GET['p'] : '' ?>" class="lang-link <?= ($lang ?? 'en') == 'en' ? 'active' : '' ?>">English</a>
            <span class="text-white-50 mx-1">|</span>
            <a href="?lang=lg<?= isset($_GET['p']) ? '&p='.$_GET['p'] : '' ?>" class="lang-link <?= ($lang ?? 'en') == 'lg' ? 'active' : '' ?>">Luganda</a>
        </div>
    </div>
</div>

<!-- Main Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bcps-navbar sticky-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= base_url ?>">
            <div class="brand-logo">
                <?php if($_settings->info('logo')): ?>
                    <img src="<?= base_url . $_settings->info('logo') ?>" alt="Logo" class="logo-img">
                <?php else: ?>
                    <div class="brand-logo-circle"><span class="brand-initials">BP</span></div>
                <?php endif; ?>
            </div>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="<?= base_url ?>"><?= __('home') ?></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=about"><?= __('about_us') ?></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=offices"><?= __('our_offices') ?></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=services"><?= __('services') ?></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=events"><?= __('events') ?></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=blog"><?= __('news') ?></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=contact"><?= __('contact') ?></a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-bcps-outline btn-sm px-3" href="<?= base_url ?>?p=login"><i class="fas fa-user-circle me-1"></i><?= __('member_login') ?></a>
                </li>
                <li class="nav-item ms-2">
                    <a class="btn btn-bcps btn-sm px-3" href="<?= base_url ?>?p=register"><i class="fas fa-user-plus me-1"></i><?= __('join_now') ?></a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Products Sub-menu -->
<div class="bcps-submenu d-none d-lg-block">
    <div class="container">
        <ul class="nav justify-content-center">
            <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=savings"><i class="fas fa-piggy-bank me-1"></i> <?= __('savings_products') ?></a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=loans"><i class="fas fa-hand-holding-usd me-1"></i> <?= __('loan_products') ?></a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=shares"><i class="fas fa-chart-line me-1"></i> <?= __('shares') ?></a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=school_pay"><i class="fas fa-graduation-cap me-1"></i> <?= __('school_pay') ?></a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=mobile"><i class="fas fa-mobile-alt me-1"></i> <?= __('mobile_banking') ?></a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=literacy"><i class="fas fa-chalkboard-teacher me-1"></i> <?= __('financial_literacy') ?></a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url ?>?p=apply"><i class="fas fa-calculator me-1"></i> <?= __('loan_calculator') ?></a></li>
        </ul>
    </div>
</div>

<!-- Flash Messages -->
<?php if($_settings->chk_flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show m-0 border-0 rounded-0" role="alert">
    <div class="container"><i class="fas fa-check-circle me-2"></i><?= Security::e($_settings->flashdata('success')) ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>


<!-- Page Content -->
<?php
$viewFile = base_app . 'app/views/' . ($bodyView ?? 'home/index') . '.php';
if (file_exists($viewFile)) include $viewFile;
?>

<!-- Download App Section -->
<section class="py-5 bg-primary text-white position-relative overflow-hidden">
    <div class="row g-0 h-100 position-absolute top-0 start-0 w-100 op-10" style="z-index:0">
        <div class="col-6 bg-gold h-100"></div>
    </div>
    <div class="container position-relative" style="z-index:1">
        <div class="row align-items-center">
            <div class="col-lg-7 text-center text-lg-start mb-4 mb-lg-0">
                <h2 class="fw-800 display-6 mb-3"><?= __('download_app_today') ?></h2>
                <p class="lead opacity-75 mb-0"><?= __('download_app_desc') ?></p>
            </div>
            <div class="col-lg-5 text-center text-lg-end">
                <div class="d-flex justify-content-center justify-content-lg-end gap-3">
                    <a href="#" class="store-btn">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="App Store" style="height: 48px;">
                    </a>
                    <a href="#" class="store-btn">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" style="height: 48px;">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bcps-footer pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="brand-logo brand-logo--sm">
                        <?php if($_settings->info('logo')): ?>
                            <img src="<?= base_url . $_settings->info('logo') ?>" alt="Logo" class="logo-img--sm">
                        <?php else: ?>
                            <div class="brand-logo-circle brand-logo-circle--sm"><span class="brand-initials brand-initials--sm">BP</span></div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="text-white fw-700 fs-5"><?= Security::e($_settings->info('name')) ?></div>
                    </div>
                </div>
                <p class="text-white-50 small">Founded to offer suitable financial services and associated non-financial services to its members across Masaka City and surrounding communities.</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="<?= Security::e($_settings->info('facebook')) ?>" class="social-icon" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?= Security::e($_settings->info('twitter')) ?>" class="social-icon" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>
                    <a href="<?= Security::e($_settings->info('instagram')) ?>" class="social-icon" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
                    <a href="https://linkedin.com/company/budducbspewosa" class="social-icon" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://tiktok.com/@budducbspewosa" class="social-icon" target="_blank" rel="noopener"><i class="fab fa-tiktok"></i></a>
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/','',$_settings->info('whatsapp')) ?>" class="social-icon" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading">Quick Links</h6>
                <ul class="footer-links">
                    <li><a href="<?= base_url ?>?p=about">About Us</a></li>
                    <li><a href="<?= base_url ?>?p=services">Our Services</a></li>
                    <li><a href="<?= base_url ?>?p=events">Events</a></li>
                    <li><a href="<?= base_url ?>?p=blog">News & Blog</a></li>
                    <li><a href="<?= base_url ?>?p=contact">Contact</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading">Services</h6>
                <ul class="footer-links">
                    <li><a href="<?= base_url ?>?p=services#savings"><?= __('savings') ?></a></li>
                    <li><a href="<?= base_url ?>?p=services#loans"><?= __('loans') ?></a></li>
                    <li><a href="<?= base_url ?>?p=services#shares"><?= __('shares') ?></a></li>
                    <li><a href="<?= base_url ?>?p=apply"><?= __('loan_calculator') ?></a></li>
                    <li><a href="<?= base_url ?>?p=register"><?= __('join_now') ?></a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6">
                <h6 class="footer-heading">Contact Us</h6>
                <ul class="footer-contact">
                    <li><i class="fas fa-map-marker-alt"></i><span><?= Security::e($_settings->info('address')) ?></span></li>
                    <li><i class="fas fa-phone"></i><a href="tel:<?= Security::e($_settings->info('phone')) ?>"><?= Security::e($_settings->info('phone')) ?></a></li>
                    <li><i class="fas fa-envelope"></i><a href="mailto:<?= Security::e($_settings->info('email')) ?>"><?= Security::e($_settings->info('email')) ?></a></li>
                    <li><i class="fab fa-whatsapp"></i><a href="https://wa.me/<?= preg_replace('/[^0-9]/','',$_settings->info('whatsapp')) ?>" target="_blank">WhatsApp Us</a></li>
                </ul>
                <div class="mt-3">
                    <div class="mb-1">
                        <span class="badge bg-success me-1"><i class="fas fa-clock me-1"></i><?= __('mon_fri') ?></span>
                        <span class="text-white-50 small"><?= date("g:i A", strtotime($_settings->info('opening_time'))) ?> – <?= date("g:i A", strtotime($_settings->info('closing_time'))) ?></span>
                    </div>
                    <div>
                        <span class="badge bg-success me-1"><i class="fas fa-clock me-1"></i><?= __('saturday') ?></span>
                        <span class="text-white-50 small">8:00 AM – 1:00 PM</span>
                    </div>
                </div>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <small class="text-white-50">&copy; <?= date('Y') ?> <?= Security::e($_settings->info('name')) ?>. All rights reserved.</small>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <small class="text-white-50">Regulated &amp; Licensed SACCO | @Bupesaco</small>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<button class="back-to-top" id="backToTop" title="Back to top"><i class="fas fa-chevron-up"></i></button>

<!-- Chatbot Widget -->
<?php include base_app . 'app/views/chatbot/widget.php'; ?>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?= base_url ?>assets/js/main.js"></script>
</body>
</html>
