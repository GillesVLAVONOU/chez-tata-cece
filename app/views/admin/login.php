<main class="admin-login-page">
    <section class="admin-login-card">
        <div class="admin-login-logo" aria-hidden="true">
            <svg viewBox="0 0 40 40" focusable="false">
                <circle cx="20" cy="20" r="11" fill="none" stroke="currentColor" stroke-width="2.4"/>
                <circle cx="20" cy="20" r="6" fill="none" stroke="currentColor" stroke-width="1.7" opacity="0.75"/>
                <path d="M6 8v12M9 8v12M12 8v12M9 20v12" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"/>
                <path d="M32 8c2.4 4.6 2.4 9.2 0 13.8V32" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"/>
            </svg>
        </div>
        <h1>Espace Administration</h1>
        <p>Chez Tata CéCé</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= url('admin', ['action' => 'authenticate']) ?>">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

            <label class="form-label" for="username">Nom d'utilisateur</label>
            <div class="input-icon-group admin-login-input">
                <span><i class="bi bi-person"></i></span>
                <input class="form-control" id="username" name="username" autocomplete="username" required>
            </div>

            <label class="form-label" for="password">Mot de passe</label>
            <div class="input-icon-group admin-login-input">
                <span><i class="bi bi-lock"></i></span>
                <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
            </div>

            <button class="btn btn-brand admin-login-submit" type="submit">
                <i class="bi bi-box-arrow-in-right"></i> Se connecter
            </button>
        </form>

        <a class="admin-login-back" href="<?= url('home') ?>"><i class="bi bi-arrow-left"></i> Retour au site</a>
        <button class="btn btn-outline-brand admin-login-install" type="button" data-install-admin-app>
            <i class="bi bi-phone"></i> Ajouter l'admin a l'ecran d'accueil
        </button>
    </section>
</main>
