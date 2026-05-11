<?php
declare(strict_types=1);

final class MenuController
{
    public function index(): void
    {
        $title = 'Menu';
        $categorieId = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;
        $categories = Categorie::all();
        $plats = Plat::all($categorieId);

        require VIEW_PATH . '/layouts/header.php';
        require VIEW_PATH . '/menu/index.php';
        require VIEW_PATH . '/layouts/footer.php';
    }

    public function details(int $id): void
    {
        $plat = Plat::find($id);
        if (!$plat) {
            redirect('menu');
        }

        $title = $plat['nom'];
        require VIEW_PATH . '/layouts/header.php';
        require VIEW_PATH . '/menu/details.php';
        require VIEW_PATH . '/layouts/footer.php';
    }
}
