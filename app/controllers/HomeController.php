<?php
declare(strict_types=1);

final class HomeController
{
    public function index(): void
    {
        $title = 'Accueil';
        $platsPopulaires = Plat::popular(4);
        $categories = Categorie::all();

        require VIEW_PATH . '/layouts/header.php';
        require VIEW_PATH . '/home/index.php';
        require VIEW_PATH . '/layouts/footer.php';
    }
}
