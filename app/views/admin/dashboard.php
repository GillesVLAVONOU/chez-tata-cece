<?php $activeAdmin = 'dashboard'; ?>
<main class="admin-app">
    <aside class="admin-sidebar">
        <a class="admin-logo" href="<?= url('admin') ?>">
            <span><i class="bi bi-shop"></i></span>
            <strong>Tata CeCe</strong>
            <small>Administration</small>
        </a>
        <nav>
            <a class="active" href="<?= url('admin') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="<?= url('admin', ['action' => 'plats']) ?>"><i class="bi bi-grid"></i> Gestion Plats</a>
            <a href="<?= url('admin', ['action' => 'commandes']) ?>"><i class="bi bi-bag-check"></i> Commandes</a>
            <a href="<?= url('admin', ['action' => 'settings']) ?>"><i class="bi bi-gear"></i> Parametres</a>
            <a href="<?= url('home') ?>"><i class="bi bi-eye"></i> Voir le site</a>
            <a class="danger" href="<?= url('admin', ['action' => 'logout']) ?>"><i class="bi bi-box-arrow-left"></i> Deconnexion</a>
        </nav>
    </aside>

    <section class="admin-main">
        <header class="admin-topbar">
            <div>
                <span class="admin-kicker">Back office</span>
                <h1>Dashboard administrateur</h1>
            </div>
            <time><?= e(date('l d M Y')) ?></time>
        </header>

        <div class="row g-3 mb-4">
            <?php foreach ([['Commandes', $stats['commandes'], 'bi-receipt'], ['Revenu', money((float) $stats['revenu']), 'bi-cash-stack'], ['Plats', $stats['plats'], 'bi-egg-fried'], ['En attente', $stats['attente'], 'bi-hourglass-split']] as $card): ?>
                <div class="col-6 col-xl-3">
                    <div class="stat-card admin-stat">
                        <i class="bi <?= e($card[2]) ?>"></i>
                        <span><?= e((string) $card[0]) ?></span>
                        <strong><?= e((string) $card[1]) ?></strong>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="admin-table-card">
            <div class="admin-table-head">
                <h2>Dernieres commandes</h2>
                <a class="btn btn-outline-brand btn-sm" href="<?= url('admin', ['action' => 'commandes']) ?>">Tout voir</a>
            </div>
            <div class="table-responsive">
                <table class="table admin-table align-middle">
                    <thead><tr><th>#</th><th>Client</th><th>Total</th><th>Statut</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($commandes as $commande): ?>
                        <tr>
                            <td>#<?= (int) $commande['id'] ?></td>
                            <td><?= e($commande['client_nom']) ?></td>
                            <td><?= money((float) $commande['total']) ?></td>
                            <td><span class="admin-state on"><?= e($commande['statut']) ?></span></td>
                            <td><?= e(date('d/m/Y H:i', strtotime($commande['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>
