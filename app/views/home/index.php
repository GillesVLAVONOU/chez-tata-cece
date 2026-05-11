<main>
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="eyebrow">Cuisine locale premium</span>
                    <h1>Les meilleures saveurs locales chez Tata CeCe</h1>
                    <p>Des plats africains chauds, bien servis et prets a etre commandes depuis votre telephone ou votre ordinateur.</p>
                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <a class="btn btn-brand btn-lg" href="<?= url('menu') ?>"><i class="bi bi-bag-plus"></i> Commander maintenant</a>
                        <a class="btn btn-outline-light btn-lg" href="#plats-populaires"><i class="bi bi-stars"></i> Voir les favoris</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-dish">
                        <img src="https://images.unsplash.com/photo-1604329760661-e71dc83f8f26?auto=format&fit=crop&w=900&q=80" alt="Plat africain servi" loading="eager">
                        <div class="hero-card">
                            <strong>+120</strong>
                            <span>commandes heureuses ce mois-ci</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container section-block" id="plats-populaires">
        <div class="section-heading">
            <span class="eyebrow dark">Les favoris</span>
            <h2>Plats populaires</h2>
            <p>Des classiques genereux pour commencer fort.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($platsPopulaires as $plat): ?>
                <?php require VIEW_PATH . '/menu/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="category-band">
        <div class="container">
            <div class="section-heading text-center">
                <span class="eyebrow dark">Categories</span>
                <h2>Choisissez votre envie</h2>
            </div>
            <div class="row g-3">
                <?php foreach ($categories as $categorie): ?>
                    <div class="col-6 col-lg-3">
                        <a class="category-tile" href="<?= url('menu', ['categorie' => $categorie['id']]) ?>">
                            <img src="<?= e($categorie['image']) ?>" alt="<?= e($categorie['nom']) ?>" loading="lazy">
                            <span><?= e($categorie['nom']) ?></span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="container section-block">
        <div class="row g-4">
            <?php foreach ([['Awa', 'Le poulet braise etait parfume, chaud et livre rapidement.'], ['Mickael', 'Panier simple, commande claire, portions tres genereuses.'], ['Grace', 'Le riz gras rappelle la maison. Je recommande sans hesiter.']] as $testimonial): ?>
                <div class="col-md-4">
                    <article class="testimonial-card">
                        <i class="bi bi-quote"></i>
                        <p><?= e($testimonial[1]) ?></p>
                        <strong><?= e($testimonial[0]) ?></strong>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>
