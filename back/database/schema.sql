-- ============================================
-- SCHEMA.SQL - Structure complète de la base de données
-- Real Portage
-- ============================================

USE bdd_real_portage;

SET FOREIGN_KEY_CHECKS = 0;

-- ============================================
-- Table des utilisateurs (authentification + rôle)
-- ============================================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'formateur') NOT NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Table des profils (infos perso + CV, alimente la plaquette) - pour les formateurs
-- ============================================
DROP TABLE IF EXISTS profils;
CREATE TABLE profils (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    date_naissance DATE NULL,
    telephone VARCHAR(20),
    photo VARCHAR(255),
    bio TEXT,
    diplomes TEXT,
    experience TEXT,
    specialites VARCHAR(255),
    fichier_cv VARCHAR(255),
    CONSTRAINT fk_profils_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Table des tokens de réinitialisation de mot de passe
-- ============================================
DROP TABLE IF EXISTS password_resets;
CREATE TABLE password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    used BOOLEAN DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_password_resets_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Table des apprenants (distincte de users : ils ne se connectent pas forcément)
-- ============================================
DROP TABLE IF EXISTS apprenants;
CREATE TABLE apprenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    ville VARCHAR(100),
    region VARCHAR(100),
    ecole VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Table des formations (les cours/matières proposés)
-- ============================================
DROP TABLE IF EXISTS formations;
CREATE TABLE formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    duree_heures INT CHECK (duree_heures > 0)
) ENGINE=InnoDB;

-- ============================================
-- Table des modules (sous-parties d'une formation)
-- ============================================
DROP TABLE IF EXISTS modules;
CREATE TABLE modules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    formation_id INT NOT NULL,
    titre VARCHAR(255) NOT NULL,
    duree_heures INT CHECK (duree_heures > 0),
    CONSTRAINT fk_modules_formation
        FOREIGN KEY (formation_id) REFERENCES formations(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Table des créneaux = journées de cours (liées à une formation et un formateur)
-- ============================================
DROP TABLE IF EXISTS creneaux;
CREATE TABLE creneaux (
    id INT AUTO_INCREMENT PRIMARY KEY,
    formation_id INT NOT NULL,
    formateur_id INT NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    lieu VARCHAR(255),
    statut ENUM('prevu', 'confirme', 'annule', 'termine') DEFAULT 'prevu',
    CONSTRAINT fk_creneaux_formation
        FOREIGN KEY (formation_id) REFERENCES formations(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_creneaux_formateur
        FOREIGN KEY (formateur_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Table de liaison : quel apprenant suit quelle formation
-- ============================================
DROP TABLE IF EXISTS inscriptions;
CREATE TABLE inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apprenant_id INT NOT NULL,
    formation_id INT NOT NULL,
    date_inscription DATE DEFAULT (CURRENT_DATE),

    UNIQUE KEY uq_inscription (apprenant_id, formation_id),

    CONSTRAINT fk_inscriptions_apprenant
        FOREIGN KEY (apprenant_id) REFERENCES apprenants(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_inscriptions_formation
        FOREIGN KEY (formation_id) REFERENCES formations(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Table des paramètres d'envoi d'email (SMTP / PHPMailer)
-- ============================================
DROP TABLE IF EXISTS parametres_mail;
CREATE TABLE parametres_mail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cle VARCHAR(100) UNIQUE NOT NULL,
    valeur VARCHAR(255)
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;