<main class="page-shell">
    <section class="container">
        <div class="row g-5 align-items-center detail-panel">
            <div class="col-lg-6">
                <img class="detail-image" src="<?= e($plat['image']) ?>" alt="<?= e($plat['nom']) ?>" loading="lazy">
            </div>
            <div class="col-lg-6">
                <span class="eyebrow dark"><?= e($plat['categorie_nom'] ?? 'Specialite') ?></span>
                <h1><?= e($plat['nom']) ?></h1>
                <p class="lead"><?= e($plat['description']) ?></p>
                <div class="detail-price"><?= money((float) $plat['prix']) ?></div>
                <button class="btn btn-brand btn-lg add-to-cart" data-plat-id="<?= (int) $plat['id'] ?>">
                    <i class="bi bi-bag-plus"></i> Ajouter au panier
                </button>
            </div>
        </div>
    </section>
</main>
