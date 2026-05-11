# Chez Tata CeCe

Application web MVC PHP 8 pour un mini restaurant : consultation du menu, panier AJAX, commande client et mini administration.

## Stack

- PHP 8 procedural oriente MVC
- MySQL / PDO
- Bootstrap 5 + Bootstrap Icons
- JavaScript Vanilla
- HTML5 / CSS3

## Installation avec XAMPP ou Wamp

1. Copiez le dossier `chez-tata-cece` dans le repertoire web :
   - XAMPP : `C:\xampp\htdocs\chez-tata-cece`
   - Wamp : `C:\wamp64\www\chez-tata-cece`

2. Lancez Apache et MySQL.

3. Importez la base :
   - Ouvrez phpMyAdmin.
   - Importez le fichier `database/restaurant.sql`.
   - La base `chez_tata_cece` sera creee automatiquement.

4. Configurez la connexion si besoin dans `app/config.php`.
   Par defaut :
   - host : `127.0.0.1`
   - database : `chez_tata_cece`
   - user : `root`
   - password : vide

   Vous pouvez aussi utiliser des variables d'environnement :
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`

5. Ouvrez le projet :

```text
http://localhost/chez-tata-cece/
```

## Pages principales

- Accueil : `index.php?page=home`
- Menu : `index.php?page=menu`
- Panier : `index.php?page=cart`
- Commande : `index.php?page=order`
- Admin : `index.php?page=admin`

## Deploiement InfinityFree

1. Dans le panel InfinityFree, creez une base MySQL avant l'import.
2. Ouvrez phpMyAdmin depuis cette base.
3. Selectionnez la base InfinityFree, puis importez :

```text
database/infinityfree_import.sql
```

N'importez pas `restaurant.sql` sur InfinityFree si l'erreur indique `Access denied` sur `CREATE DATABASE` ou `USE`, car InfinityFree impose un nom de base deja cree depuis son panel.

4. Dans `app/config.php`, remplacez les valeurs par celles donnees par InfinityFree :

```php
return [
    'db_host' => 'sqlXXX.infinityfree.com',
    'db_name' => 'if0_XXXXXXX_nomdelabase',
    'db_user' => 'if0_XXXXXXX',
    'db_pass' => 'MOT_DE_PASSE_DU_COMPTE_HEBERGEMENT',
];
```

Attention : le mot de passe MySQL est le mot de passe du compte d'hebergement InfinityFree, pas forcement le mot de passe du tableau de bord client.

## Fonctionnalites

- Affichage des plats et categories
- Details d'un plat
- Ajout au panier sans rechargement
- Mise a jour des quantites en AJAX
- Suppression d'article
- Total automatique
- Formulaire de commande securise par CSRF
- Enregistrement des commandes et details en base
- Dashboard admin
- Authentification admin avant acces au back-office
- PWA avec manifest et service worker
- Notifications navigateur pour signaler les nouvelles commandes dans l'espace admin
- Ajout, modification et suppression de plats
- Upload d'image des plats depuis l'administration
- Marquage des plats populaires
- Suivi et changement du statut des commandes

## Mise a jour si la base existe deja

Si vous aviez deja importe une ancienne version de la base, ajoutez la colonne suivante ou reimportez `database/restaurant.sql` :

```sql
ALTER TABLE plats ADD COLUMN populaire TINYINT(1) NOT NULL DEFAULT 0 AFTER disponible;
```

Pour aligner les statuts de commande avec la version actuelle :

```sql
ALTER TABLE commandes MODIFY statut ENUM('En cours', 'En preparation', 'Livree') NOT NULL DEFAULT 'En cours';
UPDATE commandes SET statut = 'En cours' WHERE statut = 'En attente';
```

Pour activer la modification du mot de passe admin sur une base deja existante :

```sql
CREATE TABLE IF NOT EXISTS admin_settings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(120) NOT NULL UNIQUE,
  setting_value TEXT NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## Securite

- PDO avec requetes preparees
- Protection XSS via `htmlspecialchars`
- Jeton CSRF sur les actions POST
- Validation serveur du formulaire de commande
- Sessions PHP pour le panier

## Structure

```text
chez-tata-cece/
  app/
    controllers/
    models/
    views/
  public/
    assets/
      css/
      js/
      images/uploads/
  database/
  routes/
  index.php
  .htaccess
```

## Note admin

Acces par defaut :

- URL : `/admin/login`
- Identifiant : `admin`
- Mot de passe : `password` ou `admin`

Vous pouvez remplacer ces valeurs avec les variables d'environnement `ADMIN_USER` et `ADMIN_PASS`. En production, utilisez plutot une table `admins` et des mots de passe hashes avec `password_hash()`.

## Notifications admin PWA

1. Connectez-vous a `/admin/login`.
2. Cliquez sur `Activer notifications` dans le haut de l'administration.
3. Gardez une page admin ouverte. Lorsqu'une nouvelle commande arrive, une notification navigateur est affichee.

Cette version utilise le service worker et un controle regulier des nouvelles commandes. Pour recevoir des notifications meme navigateur ferme, ajoutez ensuite un vrai Web Push avec cles VAPID.
