<?php if (($_GET['page'] ?? 'home') !== 'admin'): ?>
<footer class="site-footer mt-5">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <div class="footer-brand">Chez Tata CeCe</div>
                <p class="mb-0 text-white-50">Cuisine locale genereuse, commande rapide et saveurs servies avec soin.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h3>Navigation</h3>
                <a href="<?= url('home') ?>">Accueil</a>
                <a href="<?= url('menu') ?>">Menu</a>
                <a href="<?= url('cart') ?>">Panier</a>
            </div>
            <div class="col-6 col-lg-2">
                <h3>Services</h3>
                <span>Livraison</span>
                <span>A emporter</span>
                <span>Commandes groupees</span>
            </div>
            <div class="col-lg-3">
                <h3>Contact</h3>
                <span><i class="bi bi-telephone"></i> +229 01 67 92 39 92</span>
                <span><i class="bi bi-geo-alt"></i> Quartier convivial</span>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> Chez Tata CeCe. Tous droits reserves.</span>
            <a href="<?= url('admin', ['action' => 'login']) ?>">Espace admin</a>
        </div>
    </div>
</footer>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('assets/js/app.js') ?>"></script>
<script src="<?= asset('assets/js/cart.js') ?>"></script>
</body>
</html>
