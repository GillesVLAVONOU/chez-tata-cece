<?php
declare(strict_types=1);

$aliases = [
    'accueil' => 'home',
    'panier' => 'cart',
    'commander' => 'order',
    'notre-menu' => 'menu',
];
$page = $aliases[$_GET['page'] ?? 'home'] ?? ($_GET['page'] ?? 'home');
$action = $_GET['action'] ?? 'index';

try {
    match ($page) {
        'home' => (new HomeController())->index(),
        'menu' => $action === 'details'
            ? (new MenuController())->details((int) ($_GET['id'] ?? 0))
            : (new MenuController())->index(),
        'cart' => match ($action) {
            'add' => (new CartController())->add(),
            'update' => (new CartController())->update(),
            'remove' => (new CartController())->remove(),
            'summary' => (new CartController())->summary(),
            default => (new CartController())->index(),
        },
        'order' => match ($action) {
            'store' => (new OrderController())->store(),
            'success' => (new OrderController())->success((int) ($_GET['id'] ?? 0)),
            default => (new OrderController())->checkout(),
        },
        'admin' => match ($action) {
            'login' => (new AdminController())->login(),
            'authenticate' => (new AdminController())->authenticate(),
            'logout' => (new AdminController())->logout(),
            'settings' => (new AdminController())->settings(),
            'updatePassword' => (new AdminController())->updatePassword(),
            'plats' => (new AdminController())->plats(),
            'savePlat' => (new AdminController())->savePlat(),
            'deletePlat' => (new AdminController())->deletePlat(),
            'commandes' => (new AdminController())->commandes(),
            'notifications' => (new AdminController())->notifications(),
            'updateStatus' => (new AdminController())->updateStatus(),
            default => (new AdminController())->dashboard(),
        },
        default => (new HomeController())->index(),
    };
} catch (Throwable $exception) {
    http_response_code(500);
    $title = 'Erreur';
    $message = 'Une erreur est survenue. Verifiez la configuration de la base de donnees.';
    require VIEW_PATH . '/layouts/header.php';
    echo '<main class="container py-5"><div class="alert alert-danger shadow-sm">' . e($message) . '</div></main>';
    require VIEW_PATH . '/layouts/footer.php';
}
