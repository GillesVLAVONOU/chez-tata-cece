<?php
declare(strict_types=1);

final class CartController
{
    public function index(): void
    {
        $title = 'Panier';
        $items = Panier::items();
        $total = Panier::total();

        require VIEW_PATH . '/layouts/header.php';
        require VIEW_PATH . '/cart/index.php';
        require VIEW_PATH . '/layouts/footer.php';
    }

    public function add(): void
    {
        $this->requirePost();
        verify_csrf();

        $platId = (int) ($_POST['plat_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        $plat = Plat::find($platId);

        if (!$plat || !(int) $plat['disponible']) {
            $this->json(['success' => false, 'message' => 'Plat indisponible.'], 404);
        }

        Panier::add($platId, $quantity);
        $this->json(['success' => true, 'message' => 'Plat ajoute au panier.', 'cart' => $this->payload()]);
    }

    public function update(): void
    {
        $this->requirePost();
        verify_csrf();

        Panier::update((int) ($_POST['plat_id'] ?? 0), (int) ($_POST['quantity'] ?? 1));
        $this->json(['success' => true, 'message' => 'Panier mis a jour.', 'cart' => $this->payload()]);
    }

    public function remove(): void
    {
        $this->requirePost();
        verify_csrf();

        Panier::remove((int) ($_POST['plat_id'] ?? 0));
        $this->json(['success' => true, 'message' => 'Article retire.', 'cart' => $this->payload()]);
    }

    public function summary(): void
    {
        $this->json(['success' => true, 'cart' => $this->payload()]);
    }

    private function payload(): array
    {
        return [
            'count' => Panier::count(),
            'total' => Panier::total(),
            'total_formatted' => money(Panier::total()),
            'items' => array_map(static fn(array $item): array => [
                'id' => (int) $item['id'],
                'nom' => $item['nom'],
                'prix' => (float) $item['prix'],
                'prix_formatted' => money((float) $item['prix']),
                'quantite' => (int) $item['quantite'],
                'sous_total' => (float) $item['sous_total'],
                'sous_total_formatted' => money((float) $item['sous_total']),
            ], Panier::items()),
        ];
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Methode non autorisee.'], 405);
        }
    }

    private function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
