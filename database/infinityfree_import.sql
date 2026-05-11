SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS commande_details;
DROP TABLE IF EXISTS commandes;
DROP TABLE IF EXISTS plats;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS admin_settings;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE admin_settings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(120) NOT NULL UNIQUE,
  setting_value TEXT NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(120) NOT NULL,
  image VARCHAR(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE plats (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  categorie_id INT UNSIGNED NOT NULL,
  nom VARCHAR(160) NOT NULL,
  description TEXT NOT NULL,
  prix DECIMAL(10,2) NOT NULL,
  image VARCHAR(500) NOT NULL,
  disponible TINYINT(1) NOT NULL DEFAULT 1,
  populaire TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_plats_categorie (categorie_id),
  INDEX idx_plats_disponible (disponible),
  CONSTRAINT fk_plats_categories
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE commandes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_nom VARCHAR(160) NOT NULL,
  telephone VARCHAR(40) NOT NULL,
  adresse VARCHAR(255) NOT NULL,
  mode_livraison VARCHAR(50) NOT NULL,
  commentaire TEXT NULL,
  total DECIMAL(10,2) NOT NULL DEFAULT 0,
  statut VARCHAR(40) NOT NULL DEFAULT 'En cours',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_commandes_statut (statut),
  INDEX idx_commandes_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE commande_details (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  commande_id INT UNSIGNED NOT NULL,
  plat_id INT UNSIGNED NOT NULL,
  quantite INT UNSIGNED NOT NULL,
  prix DECIMAL(10,2) NOT NULL,
  INDEX idx_details_commande (commande_id),
  INDEX idx_details_plat (plat_id),
  CONSTRAINT fk_details_commandes
    FOREIGN KEY (commande_id) REFERENCES commandes(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT fk_details_plats
    FOREIGN KEY (plat_id) REFERENCES plats(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories (id, nom, image) VALUES
(1, 'Riz et sauces', 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=900&q=80'),
(2, 'Grillades', 'https://images.unsplash.com/photo-1529692236671-f1f6cf9683ba?auto=format&fit=crop&w=900&q=80'),
(3, 'Pates locales', 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=900&q=80'),
(4, 'Accompagnements', 'https://images.unsplash.com/photo-1574484284002-952d92456975?auto=format&fit=crop&w=900&q=80');

INSERT INTO plats (id, categorie_id, nom, description, prix, image, disponible, populaire) VALUES
(1, 1, 'Riz Gras', 'Riz parfume mijote dans une sauce tomate epicee avec legumes frais et viande tendre.', 2500, 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=900&q=80', 1, 1),
(2, 2, 'Poulet Braise', 'Poulet marine aux epices maison, grille lentement et servi avec sauce pimentee.', 3500, 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=900&q=80', 1, 1),
(3, 3, 'Amiwo', 'Pate rouge beninoise savoureuse accompagnee de poulet ou poisson selon disponibilite.', 3000, 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=900&q=80', 1, 0),
(4, 3, 'Pate Rouge', 'Pate locale onctueuse avec sauce tomate relevee et proteine au choix.', 2200, 'https://images.unsplash.com/photo-1625943553852-781c6dd46faa?auto=format&fit=crop&w=900&q=80', 1, 0),
(5, 1, 'Tchiep', 'Riz au poisson et legumes, inspire des grandes tables ouest-africaines.', 4000, 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=900&q=80', 1, 1),
(6, 2, 'Frites + Poisson', 'Poisson croustillant, frites dorees et sauce tomate maison.', 3800, 'https://images.unsplash.com/photo-1562967916-eb82221dfb92?auto=format&fit=crop&w=900&q=80', 1, 0),
(7, 4, 'Aloco', 'Bananes plantains dorees, croustillantes dehors et fondantes dedans.', 1500, 'https://images.unsplash.com/photo-1625937286074-9ca519d5d9df?auto=format&fit=crop&w=900&q=80', 1, 1),
(8, 4, 'Wagashi', 'Fromage peul grille ou frit, servi avec sauce epicee et crudites.', 2000, 'https://images.unsplash.com/photo-1486297678162-eb2a19b0a32d?auto=format&fit=crop&w=900&q=80', 1, 0);

INSERT INTO commandes (id, client_nom, telephone, adresse, mode_livraison, commentaire, total, statut) VALUES
(1, 'Client Demo', '+229 0100000000', 'Rue principale, Cotonou', 'Livraison', 'Peu pimente.', 6000, 'En cours');

INSERT INTO commande_details (id, commande_id, plat_id, quantite, prix) VALUES
(1, 1, 1, 1, 2500),
(2, 1, 2, 1, 3500);
