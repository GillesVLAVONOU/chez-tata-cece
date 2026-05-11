<main class="page-shell">
    <section class="container">
        <div class="menu-header">
            <div>
                <span class="eyebrow dark">Menu complet</span>
                <h1>Des plats locaux, prets a commander</h1>
            </div>
            <p>Filtrez par categorie, ajoutez au panier, puis finalisez la commande en quelques secondes.</p>
        </div>
        <div class="category-filter">
            <a class="<?= !$categorieId ? 'active' : '' ?>" href="<?= url('menu') ?>">Tout</a>
            <?php foreach ($categories as $categorie): ?>
                <a class="<?= $categorieId === (int) $categorie['id'] ? 'active' : '' ?>" href="<?= url('menu', ['categorie' => $categorie['id']]) ?>"><?= e($categorie['nom']) ?></a>
            <?php endforeach; ?>
        </div>
        <div class="row g-4">
            <?php foreach ($plats as $plat): ?>
                <?php require VIEW_PATH . '/menu/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>
