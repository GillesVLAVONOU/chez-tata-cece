<?php
$currentPage = $_GET['page'] ?? 'home';
$pageTitle = isset($title) ? e($title) . ' - Chez Tata CeCe' : 'Chez Tata CeCe';
$isAdmin = $currentPage === 'admin';
$baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$baseUrl = $baseUrl === '/' ? '' : $baseUrl;
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="description" content="Chez Tata CeCe, restaurant local moderne pour commander des plats africains savoureux en ligne.">
    <meta name="keywords" content="restaurant africain, commande en ligne, Chez Tata CeCe, plats locaux">
    <meta name="theme-color" content="#ff7a00">
    <title><?= $pageTitle ?></title>
    <link rel="manifest" href="<?= asset('manifest.webmanifest') ?>">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/images/logo-plate.svg') ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Tata CeCe">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://images.unsplash.com">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= asset('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body data-csrf="<?= e(csrf_token()) ?>" data-app-base="<?= e($baseUrl) ?>" data-admin-auth="<?= !empty($_SESSION['admin_authenticated']) ? '1' : '0' ?>">
<?php if (!$isAdmin): ?>
<nav class="navbar navbar-expand-lg fixed-top navbar-dark app-navbar">
    <div class="container">
        <a class="navbar-brand public-brand" href="<?= url('home') ?>">
            <span class="plate-logo" aria-hidden="true">
                <svg viewBox="0 0 40 40" focusable="false">
                    <circle cx="20" cy="20" r="11" fill="none" stroke="currentColor" stroke-width="2.4"/>
                    <circle cx="20" cy="20" r="6" fill="none" stroke="currentColor" stroke-width="1.7" opacity="0.75"/>
                    <path d="M6 8v12M9 8v12M12 8v12M9 20v12" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"/>
                    <path d="M32 8c2.4 4.6 2.4 9.2 0 13.8V32" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"/>
                </svg>
            </span>
            <span>Tata <strong>C&eacute;C&eacute;</strong></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-lg-auto align-items-lg-center gap-lg-4">
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'home' ? 'active' : '' ?>" href="<?= url('home') ?>"><i class="bi bi-house"></i> Accueil</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'menu' ? 'active' : '' ?>" href="<?= url('menu') ?>"><i class="bi bi-grid"></i> Notre Menu</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'order' ? 'active' : '' ?>" href="<?= Panier::count() ? url('order') : url('menu') ?>"><i class="bi bi-bag-check"></i> Commander</a></li>
            </ul>
            <a class="btn cart-pill public-cart ms-lg-2" href="<?= url('cart') ?>" aria-label="Voir le panier">
                <i class="bi bi-bag-heart-fill"></i>
                <span>Panier</span>
                <span class="cart-badge" data-cart-count><?= Panier::count() ?></span>
            </a>
        </div>
    </div>
</nav>
<?php endif; ?>
<div class="toast-container position-fixed top-0 end-0 p-3 app-toast-zone">
    <div id="appToast" class="toast border-0 shadow-lg" role="status" aria-live="polite" aria-atomic="true">
        <div class="toast-body d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill text-success"></i>
            <span data-toast-message>Action effectuee.</span>
        </div>
    </div>
</div>
