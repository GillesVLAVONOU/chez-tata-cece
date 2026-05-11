<main class="page-shell">
    <section class="container">
        <div class="success-panel">
            <i class="bi bi-check2-circle"></i>
            <span class="eyebrow dark">Commande confirmee</span>
            <h1>Merci <?= e($commande['client_nom']) ?></h1>
            <p>Votre commande #<?= (int) $commande['id'] ?> est bien enregistree. Statut actuel : <strong><?= e($commande['statut']) ?></strong>.</p>
            <div class="success-lines">
                <?php foreach ($details as $detail): ?>
                    <div><span><?= (int) $detail['quantite'] ?> x <?= e($detail['nom']) ?></span><strong><?= money((float) $detail['prix'] * (int) $detail['quantite']) ?></strong></div>
                <?php endforeach; ?>
                <div class="summary-total"><span>Total</span><strong><?= money((float) $commande['total']) ?></strong></div>
            </div>
            <a class="btn btn-brand" href="<?= url('menu') ?>">Commander autre chose</a>
        </div>
    </section>
</main>
