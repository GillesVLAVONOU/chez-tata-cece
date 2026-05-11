<div class="col-sm-6 col-lg-3">
    <article class="dish-card h-100">
        <a href="<?= url('menu', ['action' => 'details', 'id' => $plat['id']]) ?>" class="dish-image">
            <img src="<?= e($plat['image']) ?>" alt="<?= e($plat['nom']) ?>" loading="lazy">
        </a>
        <div class="dish-body">
            <div class="d-flex justify-content-between gap-2 align-items-start">
                <div>
                    <span class="dish-category"><?= e($plat['categorie_nom'] ?? 'Specialite') ?></span>
                    <h3><?= e($plat['nom']) ?></h3>
                </div>
                <strong class="dish-price"><?= money((float) $plat['prix']) ?></strong>
            </div>
            <p><?= e($plat['description']) ?></p>
            <button class="btn btn-brand w-100 add-to-cart" data-plat-id="<?= (int) $plat['id'] ?>">
                <i class="bi bi-plus-circle"></i> Ajouter au panier
            </button>
        </div>
    </article>
</div>
