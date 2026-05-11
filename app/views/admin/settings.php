<?php $activeAdmin = 'settings'; ?>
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
            <a href="<?= url('admin', ['action' => 'commandes']) ?>"><i class="bi bi-bag-check"></i> Commandes</a>
            <a class="active" href="<?= url('admin', ['action' => 'settings']) ?>"><i class="bi bi-gear"></i> Parametres</a>
            <a href="<?= url('home') ?>"><i class="bi bi-eye"></i> Voir le site</a>
            <a class="danger" href="<?= url('admin', ['action' => 'logout']) ?>"><i class="bi bi-box-arrow-left"></i> Deconnexion</a>
        </nav>
    </aside>

    <section class="admin-main">
        <header class="admin-topbar">
            <div>
                <span class="admin-kicker">Securite</span>
                <h1>Parametres administrateur</h1>
            </div>
            <time><?= e(date('l d M Y')) ?></time>
        </header>

        <div class="admin-settings-grid">
            <form class="admin-panel admin-settings-card" method="post" action="<?= url('admin', ['action' => 'updatePassword']) ?>">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <h2><i class="bi bi-shield-lock"></i> Modifier le mot de passe</h2>
                <p>Utilisez un mot de passe unique, difficile a deviner, avec au moins 8 caracteres.</p>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?= e($success) ?></div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>

                <label class="form-label" for="current_password">Mot de passe actuel</label>
                <div class="input-icon-group mb-3">
                    <span><i class="bi bi-lock"></i></span>
                    <input class="form-control" type="password" id="current_password" name="current_password" autocomplete="current-password" required>
                </div>

                <label class="form-label" for="new_password">Nouveau mot de passe</label>
                <div class="input-icon-group mb-3">
                    <span><i class="bi bi-key"></i></span>
                    <input class="form-control" type="password" id="new_password" name="new_password" autocomplete="new-password" minlength="8" required>
                </div>

                <label class="form-label" for="confirm_password">Confirmer le nouveau mot de passe</label>
                <div class="input-icon-group mb-4">
                    <span><i class="bi bi-check2-circle"></i></span>
                    <input class="form-control" type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" minlength="8" required>
                </div>

                <button class="btn btn-brand" type="submit"><i class="bi bi-save"></i> Enregistrer le mot de passe</button>
            </form>

            <aside class="admin-panel admin-settings-card">
                <h2><i class="bi bi-info-circle"></i> Infos de connexion</h2>
                <p>Apres modification, le nouveau mot de passe remplace les identifiants de demonstration.</p>
                <ul class="settings-tips">
                    <li>Identifiant actuel : <strong><?= e($_SESSION['admin_username'] ?? 'admin') ?></strong></li>
                    <li>Le mot de passe est stocke sous forme de hash.</li>
                    <li>Deconnectez-vous puis reconnectez-vous pour tester.</li>
                </ul>
            </aside>
        </div>
    </section>
</main>
