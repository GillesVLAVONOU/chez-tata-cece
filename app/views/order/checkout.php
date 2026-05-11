<?php $selectedMode = $old['mode_livraison'] ?? 'Livraison'; ?>
<main class="checkout-page">
    <section class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <form class="checkout-panel" action="<?= url('order', ['action' => 'store']) ?>" method="post">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

                    <div class="checkout-title">
                        <h1><i class="bi bi-person-circle"></i> Vos informations</h1>
                    </div>

                    <div class="checkout-fields">
                        <div>
                            <label class="form-label" for="client_nom">Nom complet <span>*</span></label>
                            <div class="input-icon-group">
                                <span><i class="bi bi-person"></i></span>
                                <input class="form-control <?= isset($errors['client_nom']) ? 'is-invalid' : '' ?>" id="client_nom" name="client_nom" placeholder="Ex: Adeola Bakayoko" value="<?= e($old['client_nom'] ?? '') ?>" required>
                            </div>
                            <div class="invalid-feedback d-block"><?= e($errors['client_nom'] ?? '') ?></div>
                        </div>

                        <div>
                            <label class="form-label" for="telephone">Telephone <span>*</span></label>
                            <div class="input-icon-group">
                                <span><i class="bi bi-telephone"></i></span>
                                <input class="form-control <?= isset($errors['telephone']) ? 'is-invalid' : '' ?>" id="telephone" name="telephone" placeholder="Ex: +229 97 00 00 00" value="<?= e($old['telephone'] ?? '') ?>" required>
                            </div>
                            <div class="invalid-feedback d-block"><?= e($errors['telephone'] ?? '') ?></div>
                        </div>

                        <div>
                            <label class="form-label" for="adresse">Adresse de livraison <span>*</span></label>
                            <div class="input-icon-group">
                                <span><i class="bi bi-geo-alt"></i></span>
                                <input class="form-control <?= isset($errors['adresse']) ? 'is-invalid' : '' ?>" id="adresse" name="adresse" placeholder="Ex: Cotonou, Cadjehoun, Rue 1234" value="<?= e($old['adresse'] ?? '') ?>" required>
                            </div>
                            <div class="invalid-feedback d-block"><?= e($errors['adresse'] ?? '') ?></div>
                        </div>

                        <div>
                            <label class="form-label">Mode de livraison</label>
                            <div class="delivery-options">
                                <input class="delivery-radio" type="radio" name="mode_livraison" value="Livraison" id="mode_livraison" <?= $selectedMode === 'Livraison' ? 'checked' : '' ?>>
                                <label class="delivery-card" for="mode_livraison">
                                    <i class="bi bi-truck"></i>
                                    <span><strong>Livraison a domicile</strong><small>30-45 min - Gratuit</small></span>
                                </label>

                                <input class="delivery-radio" type="radio" name="mode_livraison" value="A emporter" id="mode_emporter" <?= $selectedMode === 'A emporter' ? 'checked' : '' ?>>
                                <label class="delivery-card" for="mode_emporter">
                                    <i class="bi bi-shop"></i>
                                    <span><strong>Retrait sur place</strong><small>Pret en 15-20 min</small></span>
                                </label>
                            </div>
                            <div class="invalid-feedback d-block"><?= e($errors['mode_livraison'] ?? '') ?></div>
                        </div>

                        <div>
                            <label class="form-label" for="commentaire">Commentaire</label>
                            <textarea class="form-control checkout-comment" id="commentaire" name="commentaire" rows="4" placeholder="Indications, niveau de piment, precision de livraison..."><?= e($old['commentaire'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <button class="btn btn-brand btn-lg checkout-submit" type="submit"><i class="bi bi-check-circle"></i> Confirmer la commande</button>
                </form>
            </div>

            <div class="col-lg-5">
                <aside class="checkout-summary-card sticky-lg-top">
                    <h2><i class="bi bi-receipt"></i> Recapitulatif</h2>
                    <div class="summary-lines">
                        <?php foreach ($items as $item): ?>
                            <div class="summary-item">
                                <span><b><?= (int) $item['quantite'] ?>x</b> <?= e($item['nom']) ?></span>
                                <strong><?= money((float) $item['sous_total']) ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="checkout-total">
                        <span>Total a payer</span>
                        <strong><?= money($total) ?></strong>
                    </div>
                    <p><i class="bi bi-clock"></i> Livraison estimee : 30-45 minutes</p>
                    <p><i class="bi bi-telephone"></i> Le livreur vous contactera avant la livraison</p>
                    <a class="modify-cart-link" href="<?= url('cart') ?>"><i class="bi bi-arrow-left"></i> Modifier le panier</a>
                </aside>
            </div>
        </div>
    </section>
</main>
