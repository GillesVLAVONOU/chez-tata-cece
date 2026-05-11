<main class="page-shell">
    <section class="container">
        <div class="menu-header">
            <div>
                <span class="eyebrow dark">Votre panier</span>
                <h1>Verifier votre commande</h1>
            </div>
            <a class="btn btn-outline-brand" href="<?= url('menu') ?>"><i class="bi bi-arrow-left"></i> Continuer le menu</a>
        </div>

        <?php if (!$items): ?>
            <div class="empty-state">
                <i class="bi bi-bag-x"></i>
                <h2>Votre panier est vide</h2>
                <p>Ajoutez quelques saveurs locales avant de passer commande.</p>
                <a class="btn btn-brand" href="<?= url('menu') ?>">Voir le menu</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="cart-list" data-cart-list>
                        <?php foreach ($items as $item): ?>
                            <article class="cart-row" data-cart-row="<?= (int) $item['id'] ?>">
                                <img src="<?= e($item['image']) ?>" alt="<?= e($item['nom']) ?>" loading="lazy">
                                <div class="cart-info">
                                    <h2><?= e($item['nom']) ?></h2>
                                    <span><?= money((float) $item['prix']) ?></span>
                                </div>
                                <div class="quantity-control">
                                    <button type="button" data-qty-minus data-plat-id="<?= (int) $item['id'] ?>" aria-label="Diminuer"><i class="bi bi-dash"></i></button>
                                    <input type="number" min="1" max="20" value="<?= (int) $item['quantite'] ?>" data-qty-input data-plat-id="<?= (int) $item['id'] ?>">
                                    <button type="button" data-qty-plus data-plat-id="<?= (int) $item['id'] ?>" aria-label="Augmenter"><i class="bi bi-plus"></i></button>
                                </div>
                                <strong data-line-total="<?= (int) $item['id'] ?>"><?= money((float) $item['sous_total']) ?></strong>
                                <button class="btn-icon danger" type="button" data-remove-item data-plat-id="<?= (int) $item['id'] ?>" aria-label="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <aside class="order-summary">
                        <h2>Resume</h2>
                        <div><span>Articles</span><strong data-cart-count><?= Panier::count() ?></strong></div>
                        <div><span>Total</span><strong data-cart-total><?= money($total) ?></strong></div>
                        <a class="btn btn-brand btn-lg w-100" href="<?= url('order') ?>"><i class="bi bi-credit-card"></i> Passer commande</a>
                    </aside>
                </div>
            </div>
        <?php endif; ?>
    </section>
</main>
