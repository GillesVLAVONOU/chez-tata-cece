<?php
declare(strict_types=1);

final class OrderController
{
    public function checkout(): void
    {
        if (!Panier::items()) {
            redirect('menu');
        }

        $title = 'Commande';
        $items = Panier::items();
        $total = Panier::total();
        $errors = $_SESSION['checkout_errors'] ?? [];
        $old = $_SESSION['checkout_old'] ?? [];
        unset($_SESSION['checkout_errors'], $_SESSION['checkout_old']);

        require VIEW_PATH . '/layouts/header.php';
        require VIEW_PATH . '/order/checkout.php';
        require VIEW_PATH . '/layouts/footer.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('order');
        }

        verify_csrf();
        $items = Panier::items();
        if (!$items) {
            redirect('menu');
        }

        $data = [
            'client_nom' => clean_string($_POST['client_nom'] ?? '', 120),
            'telephone' => clean_string($_POST['telephone'] ?? '', 30),
            'adresse' => clean_string($_POST['adresse'] ?? '', 255),
            'mode_livraison' => clean_string($_POST['mode_livraison'] ?? '', 50),
            'commentaire' => clean_string($_POST['commentaire'] ?? '', 500),
            'total' => Panier::total(),
            'statut' => 'En cours',
        ];

        $errors = $this->validate($data);
        if ($errors) {
            $_SESSION['checkout_errors'] = $errors;
            $_SESSION['checkout_old'] = $data;
            redirect('order');
        }

        $commandeId = Commande::create($data, $items);
        Panier::clear();
        redirect('order', ['action' => 'success', 'id' => $commandeId]);
    }

    public function success(int $id): void
    {
        $commande = Commande::find($id);
        if (!$commande) {
            redirect('home');
        }

        $title = 'Commande confirmee';
        $details = CommandeDetail::forOrder($id);

        require VIEW_PATH . '/layouts/header.php';
        require VIEW_PATH . '/order/success.php';
        require VIEW_PATH . '/layouts/footer.php';
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (mb_strlen($data['client_nom']) < 2) {
            $errors['client_nom'] = 'Indiquez votre nom complet.';
        }
        if (!preg_match('/^[0-9+()\s.-]{8,30}$/', $data['telephone'])) {
            $errors['telephone'] = 'Indiquez un numero de telephone valide.';
        }
        if (mb_strlen($data['adresse']) < 5) {
            $errors['adresse'] = 'Indiquez une adresse suffisamment precise.';
        }
        if (!in_array($data['mode_livraison'], ['Livraison', 'A emporter'], true)) {
            $errors['mode_livraison'] = 'Choisissez un mode de livraison.';
        }

        return $errors;
    }
}
