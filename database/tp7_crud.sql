-- ============================================================
-- TP 7 : Centre de formation - Script de création de la base
-- ============================================================
DROP DATABASE IF EXISTS tp7_crud;
CREATE DATABASE tp7_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp7_crud;

-- Table formation (1 formation -> N étudiants, 1 formation -> N modules)
CREATE TABLE formation (
    id_formation INT AUTO_INCREMENT PRIMARY KEY,
    titre        VARCHAR(100) NOT NULL,
    niveau       VARCHAR(50)  NOT NULL,
    duree_heures INT          NOT NULL,
    description  TEXT NULL
) ENGINE=InnoDB;

-- Table etudiant (N étudiants -> 1 formation)
CREATE TABLE etudiant (
    id_etudiant   INT AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(60)  NOT NULL,
    prenom        VARCHAR(60)  NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    date_naissance DATE NULL,
    id_formation  INT NOT NULL,
    CONSTRAINT fk_etudiant_formation FOREIGN KEY (id_formation)
        REFERENCES formation(id_formation)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Table module (N modules -> 1 formation)
CREATE TABLE `module` (
    id_module     INT AUTO_INCREMENT PRIMARY KEY,
    intitule      VARCHAR(100) NOT NULL,
    volume_horaire INT NOT NULL,
    coefficient   DECIMAL(3,1) NOT NULL DEFAULT 1.0,
    id_formation  INT NOT NULL,
    CONSTRAINT fk_module_formation FOREIGN KEY (id_formation)
        REFERENCES formation(id_formation)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------- Données de test -------------------------
INSERT INTO formation (titre, niveau, duree_heures, description) VALUES
('Développement Web Full Stack', 'Licence', 600, 'HTML, CSS, JavaScript, PHP, MySQL'),
('Réseaux et Cybersécurité',     'Licence', 520, 'Réseaux, systèmes et sécurité'),
('Data Science et IA',           'Master',  700, 'Python, statistiques, machine learning');

INSERT INTO etudiant (nom, prenom, email, date_naissance, id_formation) VALUES
('Alaoui',  'Sara',   'sara.alaoui@example.com',   '2003-04-12', 1),
('Benani',  'Youssef','youssef.benani@example.com','2002-11-03', 1),
('El Idrissi','Hajar','hajar.idrissi@example.com', '2003-07-25', 2),
('Tazi',    'Omar',   'omar.tazi@example.com',     '2001-01-18', 3);

INSERT INTO `module` (intitule, volume_horaire, coefficient, id_formation) VALUES
('HTML et CSS',            40, 2.0, 1),
('PHP et PDO',             60, 3.0, 1),
('Bases de données MySQL', 50, 3.0, 1),
('Protocoles réseau',      45, 2.5, 2),
('Sécurité des systèmes',  55, 3.0, 2),
('Python pour la data',    60, 3.0, 3);
