<?php
declare(strict_types=1);

final class AdminController
{
    public function login(): void
    {
        if ($this->isAuthenticated()) {
            redirect('admin');
        }

        $title = 'Connexion admin';
        $error = $_SESSION['admin_login_error'] ?? null;
        unset($_SESSION['admin_login_error']);

        require VIEW_PATH . '/layouts/header.php';
        require VIEW_PATH . '/admin/login.php';
        require VIEW_PATH . '/layouts/footer.php';
    }

    public function authenticate(): void
    {
        $this->requirePost();
        verify_csrf();

        $username = strtolower(clean_string($_POST['username'] ?? '', 80));
        $password = trim((string) ($_POST['password'] ?? ''));
        $expectedUser = strtolower(AdminSetting::get('admin_username') ?: (string) (getenv('ADMIN_USER') ?: 'admin'));
        $passwordIsValid = $this->passwordIsValid($password);

        if (hash_equals($expectedUser, $username) && $passwordIsValid) {
            session_regenerate_id(true);
            $_SESSION['admin_authenticated'] = true;
            $_SESSION['admin_username'] = $username;
            redirect('admin');
        }

        $_SESSION['admin_login_error'] = 'Identifiants incorrects.';
        redirect('admin', ['action' => 'login']);
    }

    public function logout(): void
    {
        unset($_SESSION['admin_authenticated'], $_SESSION['admin_username']);
        redirect('admin', ['action' => 'login']);
    }

    public function dashboard(): void
    {
        $this->requireAuth();
        $title = 'Administration';
        $stats = Commande::stats();
        $commandes = array_slice(Commande::all(), 0, 6);

        require VIEW_PATH . '/layouts/header.php';
        require VIEW_PATH . '/admin/dashboard.php';
        require VIEW_PATH . '/layouts/footer.php';
    }

    public function plats(): void
    {
        $this->requireAuth();
        $title = 'Gestion des plats';
        $plats = Plat::all(null, false);
        $categories = Categorie::all();
        $editPlat = isset($_GET['id']) ? Plat::find((int) $_GET['id']) : null;

        require VIEW_PATH . '/layouts/header.php';
        require VIEW_PATH . '/admin/plats.php';
        require VIEW_PATH . '/layouts/footer.php';
    }

    public function savePlat(): void
    {
        $this->requireAuth();
        $this->requirePost();
        verify_csrf();

        $data = [
            'categorie_id' => max(1, (int) ($_POST['categorie_id'] ?? 0)),
            'nom' => clean_string($_POST['nom'] ?? '', 120),
            'description' => clean_string($_POST['description'] ?? '', 700),
            'prix' => max(0, (float) ($_POST['prix'] ?? 0)),
            'image' => $this->resolveImage(),
            'disponible' => isset($_POST['disponible']) ? 1 : 0,
            'populaire' => isset($_POST['populaire']) ? 1 : 0,
        ];

        if (mb_strlen($data['nom']) < 2 || $data['prix'] <= 0) {
            redirect('admin', ['action' => 'plats']);
        }

        $id = (int) ($_POST['id'] ?? 0);
        $id > 0 ? Plat::update($id, $data) : Plat::create($data);
        redirect('admin', ['action' => 'plats']);
    }

    public function deletePlat(): void
    {
        $this->requireAuth();
        $this->requirePost();
        verify_csrf();

        Plat::delete((int) ($_POST['id'] ?? 0));
        redirect('admin', ['action' => 'plats']);
    }

    public function commandes(): void
    {
        $this->requireAuth();
        $title = 'Commandes';
        $commandes = Commande::all();

        require VIEW_PATH . '/layouts/header.php';
        require VIEW_PATH . '/admin/commandes.php';
        require VIEW_PATH . '/layouts/footer.php';
    }

    public function updateStatus(): void
    {
        $this->requireAuth();
        $this->requirePost();
        verify_csrf();

        Commande::updateStatus((int) ($_POST['id'] ?? 0), clean_string($_POST['statut'] ?? '', 40));
        redirect('admin', ['action' => 'commandes']);
    }

    public function notifications(): void
    {
        $this->requireAuth();

        $since = max(0, (int) ($_GET['since'] ?? 0));
        $orders = $since > 0 ? Commande::afterId($since) : [];
        $latestId = Commande::latestId();

        $this->json([
            'success' => true,
            'latest_id' => $latestId,
            'orders' => array_map(static fn(array $order): array => [
                'id' => (int) $order['id'],
                'client_nom' => $order['client_nom'],
                'telephone' => $order['telephone'],
                'total' => money((float) $order['total']),
                'statut' => $order['statut'],
                'created_at' => $order['created_at'],
            ], $orders),
        ]);
    }

    public function settings(): void
    {
        $this->requireAuth();

        $title = 'Parametres admin';
        $success = $_SESSION['admin_settings_success'] ?? null;
        $error = $_SESSION['admin_settings_error'] ?? null;
        unset($_SESSION['admin_settings_success'], $_SESSION['admin_settings_error']);

        require VIEW_PATH . '/layouts/header.php';
        require VIEW_PATH . '/admin/settings.php';
        require VIEW_PATH . '/layouts/footer.php';
    }

    public function updatePassword(): void
    {
        $this->requireAuth();
        $this->requirePost();
        verify_csrf();

        $currentPassword = trim((string) ($_POST['current_password'] ?? ''));
        $newPassword = trim((string) ($_POST['new_password'] ?? ''));
        $confirmPassword = trim((string) ($_POST['confirm_password'] ?? ''));

        if (!$this->passwordIsValid($currentPassword)) {
            $_SESSION['admin_settings_error'] = 'Mot de passe actuel incorrect.';
            redirect('admin', ['action' => 'settings']);
        }

        if (mb_strlen($newPassword) < 8) {
            $_SESSION['admin_settings_error'] = 'Le nouveau mot de passe doit contenir au moins 8 caracteres.';
            redirect('admin', ['action' => 'settings']);
        }

        if ($newPassword !== $confirmPassword) {
            $_SESSION['admin_settings_error'] = 'La confirmation ne correspond pas au nouveau mot de passe.';
            redirect('admin', ['action' => 'settings']);
        }

        AdminSetting::set('admin_password_hash', password_hash($newPassword, PASSWORD_DEFAULT));
        $_SESSION['admin_settings_success'] = 'Mot de passe administrateur mis a jour.';
        redirect('admin', ['action' => 'settings']);
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin');
        }
    }

    private function requireAuth(): void
    {
        if (!$this->isAuthenticated()) {
            redirect('admin', ['action' => 'login']);
        }
    }

    private function isAuthenticated(): bool
    {
        return ($_SESSION['admin_authenticated'] ?? false) === true;
    }

    private function passwordIsValid(string $password): bool
    {
        $passwordHash = AdminSetting::get('admin_password_hash');
        if ($passwordHash) {
            return password_verify($password, $passwordHash);
        }

        $allowedPasswords = array_filter([
            (string) (getenv('ADMIN_PASS') ?: 'password'),
            'admin',
        ]);

        foreach ($allowedPasswords as $allowedPassword) {
            if (hash_equals($allowedPassword, $password)) {
                return true;
            }
        }

        return false;
    }

    private function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function resolveImage(): string
    {
        $current = clean_string($_POST['existing_image'] ?? '', 500);
        $fallback = clean_string($_POST['image'] ?? '', 500);

        if (empty($_FILES['image_file']['tmp_name']) || !is_uploaded_file($_FILES['image_file']['tmp_name'])) {
            return $current ?: $fallback;
        }

        $file = $_FILES['image_file'];
        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            return $current ?: $fallback;
        }

        $mime = mime_content_type($file['tmp_name']);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($extensions[$mime])) {
            return $current ?: $fallback;
        }

        $uploadDir = BASE_PATH . '/public/assets/images/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = 'plat-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $extensions[$mime];
        $target = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return $current ?: $fallback;
        }

        return asset('assets/images/uploads/' . $filename);
    }
}
