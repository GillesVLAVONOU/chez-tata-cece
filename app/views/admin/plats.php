<?php
/** @var array<int, array<string, mixed>> $plats */
/** @var array<int, array<string, mixed>> $categories */
/** @var array<string, mixed>|null $editPlat */
$plats = $plats ?? [];
$categories = $categories ?? [];
$editPlat = $editPlat ?? null;
$activeAdmin = 'plats';
$editPlatId = (int) ($editPlat['id'] ?? 0);
$editCategorieId = (int) ($editPlat['categorie_id'] ?? 0);
$editDisponible = (int) ($editPlat['disponible'] ?? 1) === 1;
$editPopulaire = (int) ($editPlat['populaire'] ?? 0) === 1;
?>
<main class="admin-app">
    <aside class="admin-sidebar">
        <a class="admin-logo" href="<?= url('admin') ?>">
            <span><i class="bi bi-shop"></i></span>
            <strong>Tata CeCe</strong>
            <small>Administration</small>
        </a>
        <nav>
            <a class="<?= $activeAdmin === 'dashboard' ? 'active' : '' ?>" href="<?= url('admin') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a class="<?= $activeAdmin === 'plats' ? 'active' : '' ?>" href="<?= url('admin', ['action' => 'plats']) ?>"><i class="bi bi-grid"></i> Gestion Plats</a>
            <a class="<?= $activeAdmin === 'commandes' ? 'active' : '' ?>" href="<?= url('admin', ['action' => 'commandes']) ?>"><i class="bi bi-bag-check"></i> Commandes</a>
            <a class="<?= $activeAdmin === 'settings' ? 'active' : '' ?>" href="<?= url('admin', ['action' => 'settings']) ?>"><i class="bi bi-gear"></i> Parametres</a>
            <a href="<?= url('home') ?>"><i class="bi bi-eye"></i> Voir le site</a>
            <a class="danger" href="<?= url('admin', ['action' => 'logout']) ?>"><i class="bi bi-box-arrow-left"></i> Deconnexion</a>
        </nav>
    </aside>

    <section class="admin-main">
        <header class="admin-topbar">
            <div>
                <span class="admin-kicker">Catalogue</span>
                <h1>Gestion Administrateur <i class="bi bi-tools"></i></h1>
            </div>
            <time><?= e(date('l d M Y')) ?></time>
        </header>

        <div class="admin-toolbar">
            <div>
                <h2>Plats du restaurant</h2>
                <p>Ajoutez, modifiez et organisez les plats affiches aux clients.</p>
            </div>
            <button class="btn btn-brand admin-add-btn" type="button" data-bs-toggle="modal" data-bs-target="#platModal">
                <i class="bi bi-plus-circle"></i> Ajouter un plat
            </button>
        </div>

        <div class="admin-table-card">
            <div class="table-responsive">
                <table class="table admin-table align-middle">
                    <thead>
                    <tr>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Categorie</th>
                        <th>Prix</th>
                        <th>Disponible</th>
                        <th>Populaire</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($plats as $plat): ?>
                        <tr>
                            <td><img class="admin-dish-thumb" src="<?= e($plat['image']) ?>" alt="<?= e($plat['nom']) ?>" loading="lazy"></td>
                            <td>
                                <strong><?= e($plat['nom']) ?></strong>
                                <span><?= e(mb_substr($plat['description'], 0, 62)) ?>...</span>
                            </td>
                            <td><?= e($plat['categorie_nom'] ?? '') ?></td>
                            <td><strong><?= money((float) $plat['prix']) ?></strong></td>
                            <?php
                            $isDisponible = (int) $plat['disponible'] === 1;
                            $isPopulaire = (int) ($plat['populaire'] ?? 0) === 1;
                            ?>
                            <?php $stateClass = $isDisponible ? 'on' : 'off'; ?>
                            <?php $stateLabel = $isDisponible ? 'Oui' : 'Non'; ?>
                            <?php $starClass = $isPopulaire ? 'bi-star-fill text-warning' : 'bi-star'; ?>
                            <td><span class="admin-state <?= $stateClass ?>"><?= $stateLabel ?></span></td>
                            <td><i class="bi <?= $starClass ?>"></i></td>
                            <td>
                                <a class="admin-icon-btn" href="<?= url('admin', ['action' => 'plats', 'id' => $plat['id']]) ?>" aria-label="Modifier"><i class="bi bi-pencil"></i></a>
                                <form class="d-inline" method="post" action="<?= url('admin', ['action' => 'deletePlat']) ?>" onsubmit="return confirm('Supprimer ce plat ?')">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $plat['id'] ?>">
                                    <button class="admin-icon-btn danger" type="submit" aria-label="Supprimer"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<?php if ($editPlat): ?>
    <div data-auto-modal="#platModal"></div>
<?php endif; ?>



