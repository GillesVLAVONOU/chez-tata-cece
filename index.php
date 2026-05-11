<?php
declare(strict_types=1);

session_start();

define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');
define('VIEW_PATH', APP_PATH . '/views');
define('PUBLIC_PATH', BASE_PATH . '/public');

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function asset(string $path): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    return ($base === '/' ? '' : $base) . '/public/' . ltrim($path, '/');
}

function url(string $route = 'home', array $params = []): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    $base = $base === '/' ? '' : $base;
    $publicRoutes = [
        'home' => 'accueil',
        'menu' => 'menu',
        'cart' => 'panier',
        'order' => 'commander',
        'admin' => 'admin',
    ];
    $routePath = $publicRoutes[$route] ?? $route;
    $action = $params['action'] ?? null;
    $id = $params['id'] ?? null;
    unset($params['action'], $params['id']);

    $path = $base . '/' . trim($routePath, '/');
    if ($action && $action !== 'index') {
        $path .= '/' . rawurlencode((string) $action);
    }
    if ($id) {
        $path .= '/' . rawurlencode((string) $id);
    }

    return $params ? $path . '?' . http_build_query($params) : $path;
}

function redirect(string $route, array $params = []): never
{
    header('Location: ' . url($route, $params));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['_csrf'] ?? '', (string) $token)) {
        http_response_code(419);
        exit('Jeton CSRF invalide.');
    }
}

function clean_string(?string $value, int $max = 255): string
{
    $value = trim((string) $value);
    $value = preg_replace('/\s+/', ' ', $value) ?? '';
    return mb_substr($value, 0, $max);
}

function money(float $amount): string
{
    return number_format($amount, 0, ',', ' ') . ' FCFA';
}

spl_autoload_register(static function (string $class): void {
    foreach ([APP_PATH . '/controllers', APP_PATH . '/models'] as $dir) {
        $file = $dir . '/' . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

if (!isset($_GET['page'])) {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    if ($basePath && str_starts_with($requestPath, $basePath)) {
        $requestPath = substr($requestPath, strlen($basePath));
    }

    $segments = array_values(array_filter(explode('/', trim($requestPath, '/'))));
    if (($segments[0] ?? '') === 'index.php') {
        array_shift($segments);
    }

    if ($segments) {
        $routeAliases = [
            'accueil' => 'home',
            'panier' => 'cart',
            'commander' => 'order',
            'notre-menu' => 'menu',
        ];
        $_GET['page'] = $routeAliases[$segments[0]] ?? $segments[0];
        $_GET['action'] = $segments[1] ?? ($_GET['action'] ?? 'index');
        if (isset($segments[2]) && !isset($_GET['id'])) {
            $_GET['id'] = $segments[2];
        }
    }
}

require_once BASE_PATH . '/routes/web.php';
