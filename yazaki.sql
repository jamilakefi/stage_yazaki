CREATE DATABASE IF NOT EXISTS decharges_yazaki
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE decharges_yazaki;

CREATE TABLE users (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom            VARCHAR(100) NOT NULL,
    prenom         VARCHAR(100) NOT NULL,
    email          VARCHAR(150) NOT NULL,
    password       VARCHAR(255) NOT NULL,
    departement    VARCHAR(100) NOT NULL,
    role           ENUM('admin', 'utilisateur') NOT NULL DEFAULT 'utilisateur',
    date_creation  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uniq_users_email (email)
) ENGINE = InnoDB;

CREATE TABLE categories (
    id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom  VARCHAR(100) NOT NULL,

    UNIQUE KEY uniq_categories_nom (nom)
) ENGINE = InnoDB;

CREATE TABLE produits (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categorie_id   INT UNSIGNED NOT NULL,
    nom            VARCHAR(150) NOT NULL,
    marque         VARCHAR(100) NOT NULL,
    modele         VARCHAR(100) NOT NULL,
    asset          VARCHAR(50)  NULL,
    sn             VARCHAR(100) NULL,
    etat           ENUM('Neuf', 'Bon', 'Moyen', 'Mauvais') NOT NULL DEFAULT 'Bon',
    status         ENUM('Disponible', 'Attribué', 'Maintenance', 'Hors service')
                       NOT NULL DEFAULT 'Disponible',
    date_ajout     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uniq_produits_asset (asset),
    UNIQUE KEY uniq_produits_sn (sn),

    CONSTRAINT fk_produits_categorie
        FOREIGN KEY (categorie_id) REFERENCES categories(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE demandes (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id        INT UNSIGNED NOT NULL,
    date_creation  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut         ENUM('En attente', 'Approuvée', 'Refusée') NOT NULL DEFAULT 'En attente',

    CONSTRAINT fk_demandes_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE demande_produits (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    demande_id   INT UNSIGNED NOT NULL,
    produit_id   INT UNSIGNED NOT NULL,

    UNIQUE KEY uniq_demande_produit (demande_id, produit_id),

    CONSTRAINT fk_demande_produits_demande
        FOREIGN KEY (demande_id) REFERENCES demandes(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_demande_produits_produit
        FOREIGN KEY (produit_id) REFERENCES produits(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE decharges (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id        INT UNSIGNED NOT NULL,
    demande_id     INT UNSIGNED NULL,
    date_creation  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uniq_decharges_demande (demande_id),

    CONSTRAINT fk_decharges_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_decharges_demande
        FOREIGN KEY (demande_id) REFERENCES demandes(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE decharge_produits (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    decharge_id  INT UNSIGNED NOT NULL,
    produit_id   INT UNSIGNED NOT NULL,

    UNIQUE KEY uniq_decharge_produit (decharge_id, produit_id),

    CONSTRAINT fk_decharge_produits_decharge
        FOREIGN KEY (decharge_id) REFERENCES decharges(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_decharge_produits_produit
        FOREIGN KEY (produit_id) REFERENCES produits(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE = InnoDB;

INSERT INTO users (nom, prenom, email, password, departement, role) VALUES
('Elkefi', 'Jamila',  'jamila@yazaki.com', '$2y$10$h6LlwhLoQ4MerpN51ldpTe8ld/G2qnog1O7W97ARPwOKGPa8jU5Ia', 'Informatique', 'admin'),
('Joudi',  'Maram',  'maram@yazaki.com',  '$2y$10$4n3BW/cmxgB7DHsH5bHAtuyCjtIrFIGXQmPp0K2iJnOfdmUP5uIje', 'Production',   'utilisateur');

INSERT INTO categories (nom) VALUES
('Ordinateurs'),
('Écrans'),
('Périphériques'),
('Téléphonie'),
('Imprimantes'),
('Réseau'),
('Stockage'),
('Accessoires');

INSERT INTO produits (categorie_id, nom, marque, modele, asset, sn, etat, status) VALUES
(1, 'Latitude 5420',  'Dell',      'Latitude 5420', 'AST-0001', 'DELL5420-001', 'Neuf',   'Disponible'),
(1, 'ThinkPad T14',   'Lenovo',    'ThinkPad T14',  'AST-0002', 'LEN-T14-002',  'Bon',    'Attribué'),
(2, 'P2419H',         'Dell',      'P2419H',        'AST-0003', 'DELLP2419-003','Bon',    'Disponible'),
(3, 'MX Master 3',    'Logitech',  'MX Master 3',   'AST-0004', 'LOGI-MX3-004', 'Neuf',   'Disponible'),
(3, 'Clavier K120',   'Logitech',  'K120',          'AST-0005', 'LOGI-K120-005','Moyen',  'Maintenance'),
(4, 'iPhone SE',      'Apple',     'iPhone SE',     'AST-0006', 'APL-SE-006',   'Mauvais','Hors service'),
(1, 'OptiPlex 7090',       'Dell',     'OptiPlex 7090',      'AST-0010', 'DELL-OPX7090-010', 'Neuf', 'Disponible'),
(1, 'EliteBook 840 G9',    'HP',       'EliteBook 840 G9',   'AST-0011', 'HP-EB840-011',     'Neuf', 'Disponible'),
(2, 'U2422H',              'Dell',     'U2422H',             'AST-0012', 'DELL-U2422H-012',  'Bon',  'Disponible'),
(2, '24MK430H',            'LG',       '24MK430H',           'AST-0013', 'LG-24MK430-013',   'Bon',  'Disponible'),
(3, 'MX Keys',             'Logitech', 'MX Keys',            'AST-0014', 'LOGI-MXK-014',     'Neuf', 'Disponible'),
(3, 'C920',                'Logitech', 'C920 HD Pro',        'AST-0015', 'LOGI-C920-015',    'Bon',  'Disponible'),
(4, 'Galaxy A54',          'Samsung',  'Galaxy A54',         'AST-0016', 'SAM-A54-016',      'Neuf', 'Disponible'),
(4, 'iPhone 13',           'Apple',    'iPhone 13',          'AST-0017', 'APL-IP13-017',     'Bon',  'Disponible'),
(5, 'LaserJet Pro M404dn', 'HP',       'LaserJet Pro M404dn','AST-0018', 'HP-M404-018',      'Neuf', 'Disponible'),
(5, 'PIXMA G3010',         'Canon',    'PIXMA G3010',        'AST-0019', 'CAN-G3010-019',    'Bon',  'Disponible'),
(6, 'TL-SG108',            'TP-Link',  'TL-SG108',           'AST-0020', 'TPL-SG108-020',    'Neuf', 'Disponible'),
(6, 'RV340',               'Cisco',    'RV340',              'AST-0021', 'CIS-RV340-021',    'Bon',  'Disponible'),
(7, 'Disque externe 2To',  'Seagate',  'Expansion 2TB',      'AST-0022', 'SEA-EXP2TB-022',   'Neuf', 'Disponible'),
(7, 'Clé USB 64Go',        'SanDisk',  'Ultra 64GB',         'AST-0023', 'SAN-ULT64-023',    'Neuf', 'Disponible'),
(8, 'Sac de transport',    'Dell',     'Professional 15"',   'AST-0024', 'DELL-BAG15-024',   'Neuf', 'Disponible');
