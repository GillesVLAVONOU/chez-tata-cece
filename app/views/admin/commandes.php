<?php $activeAdmin = 'commandes'; ?>
<main class="admin-app">
    <aside class="admin-sidebar">
        <a class="admin-logo" href="<?= url('admin') ?>">
            <span><i class="bi bi-shop"></i></span>
            <strong>Tata CeCe</strong>
            <small>Administration</small>
        </a>
        <nav>
            <a href="<?= url('admin') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="<?= url('admin', ['action' => 'plats']) ?>"><i class="bi bi-grid"></i> Gestion Plats</a>
            <a class="active" href="<?= url('admin', ['action' => 'commandes']) ?>"><i class="bi bi-bag-check"></i> Commandes</a>
            <a href="<?= url('admin', ['action' => 'settings']) ?>"><i class="bi bi-gear"></i> Parametres</a>
            <a href="<?= url('home') ?>"><i class="bi bi-eye"></i> Voir le site</a>
            <a class="danger" href="<?= url('admin', ['action' => 'logout']) ?>"><i class="bi bi-box-arrow-left"></i> Deconnexion</a>
        </nav>
    </aside>

    <section class="admin-main">
        <header class="admin-topbar">
            <div>
                <span class="admin-kicker">Suivi</span>
                <h1>Commandes clients</h1>
            </div>
            <time><?= e(date('l d M Y')) ?></time>
        </header>

        <div class="admin-table-card">
            <div class="table-responsive">
                <table class="table admin-table align-middle">
                    <thead><tr><th>#</th><th>Client</th><th>Telephone</th><th>Mode</th><th>Total</th><th>Statut</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($commandes as $commande): ?>
                        <tr>
                            <td>#<?= (int) $commande['id'] ?></td>
                            <td><?= e($commande['client_nom']) ?></td>
                            <td><?= e($commande['telephone']) ?></td>
                            <td><?= e($commande['mode_livraison']) ?></td>
                            <td><?= money((float) $commande['total']) ?></td>
                            <td>
                                <form method="post" action="<?= url('admin', ['action' => 'updateStatus']) ?>">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $commande['id'] ?>">
                                    <select class="form-select form-select-sm" name="statut" onchange="this.form.submit()">
                                        <?php foreach (['En cours', 'En preparation', 'Livree'] as $statut): ?>
                                            <option value="<?= e($statut) ?>" <?= $commande['statut'] === $statut ? 'selected' : '' ?>><?= e($statut) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </td>
                            <td><?= e(date('d/m/Y H:i', strtotime($commande['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>
