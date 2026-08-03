-- ============================================================================
-- BASE DE DONNÉES : Karting Tipazia Parc
-- Description : Schéma complet pour l'application de gestion du karting
-- SGBD : MySQL 8.0+
-- ============================================================================

SET FOREIGN_KEY_CHECKS = 0;
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS karting_tipazia
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE karting_tipazia;

-- ============================================================================
-- TABLE : users (authentification / rôles applicatifs)
-- ============================================================================
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('superviseur','accueil','pistard','mecanicien') NOT NULL DEFAULT 'accueil',
    personnel_id BIGINT UNSIGNED NULL, -- lien optionnel vers la fiche personnel
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role)
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : personnel
-- ============================================================================
CREATE TABLE personnel (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    poste ENUM('mecanicien','pistard','accueil','superviseur') NOT NULL,
    salaire_mensuel DECIMAL(10,2) NOT NULL,
    email VARCHAR(150) NULL UNIQUE,
    telephone VARCHAR(20) NOT NULL,
    date_embauche DATE NOT NULL,
    statut ENUM('actif','en_conge','arret') NOT NULL DEFAULT 'actif',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_personnel_poste (poste),
    INDEX idx_personnel_statut (statut)
) ENGINE=InnoDB;

ALTER TABLE users
    ADD CONSTRAINT fk_users_personnel
    FOREIGN KEY (personnel_id) REFERENCES personnel(id) ON DELETE SET NULL;

-- ============================================================================
-- TABLE : karts
-- ============================================================================
CREATE TABLE karts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(10) NOT NULL UNIQUE, -- K01 à K10
    modele VARCHAR(100) NOT NULL DEFAULT 'Standard',
    moteur_type VARCHAR(50) NOT NULL DEFAULT '390cv',
    moteur_serie VARCHAR(100) NULL,
    heures_fonctionnement FLOAT NOT NULL DEFAULT 0,
    heures_depuis_revision FLOAT NOT NULL DEFAULT 0,
    statut ENUM('disponible','en_piste','en_maintenance','hors_service') NOT NULL DEFAULT 'disponible',
    date_derniere_revision DATE NULL,
    coque_etat ENUM('bon','moyen','a_repare') NOT NULL DEFAULT 'bon',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_karts_statut (statut),
    INDEX idx_karts_heures_revision (heures_depuis_revision)
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : clients
-- ============================================================================
CREATE TABLE clients (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NULL,
    date_naissance DATE NULL,
    est_membre BOOLEAN NOT NULL DEFAULT FALSE,
    date_adhesion DATE NULL,
    total_depense DECIMAL(12,2) NOT NULL DEFAULT 0,
    points_fidelite INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE INDEX idx_clients_telephone (telephone),
    INDEX idx_clients_nom_prenom (nom, prenom)
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : sessions (courses)
-- ============================================================================
CREATE TABLE sessions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id BIGINT UNSIGNED NOT NULL,
    kart_id BIGINT UNSIGNED NOT NULL,
    pistard_id BIGINT UNSIGNED NULL,
    date_heure DATETIME NOT NULL,
    duree ENUM('5min','10min') NOT NULL DEFAULT '5min',
    type_session ENUM('decouverte_enfant','sportive_adulte','endurance','groupe','abonnement') NOT NULL,
    tarif DECIMAL(10,2) NOT NULL,
    temps_meilleur_tour FLOAT NULL,
    temps_total FLOAT NULL,
    nombre_tours INT NOT NULL DEFAULT 0,
    statut ENUM('planifiee','en_cours','terminee','annulee') NOT NULL DEFAULT 'planifiee',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_sessions_client FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    CONSTRAINT fk_sessions_kart FOREIGN KEY (kart_id) REFERENCES karts(id) ON DELETE RESTRICT,
    CONSTRAINT fk_sessions_pistard FOREIGN KEY (pistard_id) REFERENCES personnel(id) ON DELETE SET NULL,
    INDEX idx_sessions_date (date_heure),
    INDEX idx_sessions_statut (statut),
    INDEX idx_sessions_kart (kart_id)
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : maintenance
-- ============================================================================
CREATE TABLE maintenance (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kart_id BIGINT UNSIGNED NOT NULL,
    mecanicien_id BIGINT UNSIGNED NOT NULL,
    type_intervention ENUM('revision_moteur','reparation_coque','changement_pneus','freins','vidange','autre') NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NULL,
    cout_pieces DECIMAL(10,2) NOT NULL DEFAULT 0,
    description TEXT NULL,
    heures_moteur_avant FLOAT NOT NULL DEFAULT 0,
    heures_moteur_apres FLOAT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_maintenance_kart FOREIGN KEY (kart_id) REFERENCES karts(id) ON DELETE CASCADE,
    CONSTRAINT fk_maintenance_mecanicien FOREIGN KEY (mecanicien_id) REFERENCES personnel(id) ON DELETE RESTRICT,
    INDEX idx_maintenance_kart (kart_id),
    INDEX idx_maintenance_dates (date_debut, date_fin)
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : reservations_groupe
-- ============================================================================
CREATE TABLE reservations_groupe (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom_groupe VARCHAR(150) NOT NULL,
    client_reference VARCHAR(150) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NULL,
    date_reservation DATE NOT NULL,
    heure_debut TIME NOT NULL,
    nombre_participants INT NOT NULL,
    type_pack ENUM('team_building','anniversaire','scolaire','competition') NOT NULL,
    tarif_total DECIMAL(12,2) NOT NULL,
    acompte DECIMAL(10,2) NOT NULL DEFAULT 0,
    statut ENUM('en_attente','confirmee','realisee','annulee') NOT NULL DEFAULT 'en_attente',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_resa_groupe_date (date_reservation),
    INDEX idx_resa_groupe_statut (statut)
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : stocks_pieces
-- ============================================================================
CREATE TABLE stocks_pieces (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom_piece VARCHAR(150) NOT NULL,
    reference_fournisseur VARCHAR(100) NULL,
    quantite_stock INT NOT NULL DEFAULT 0,
    seuil_alerte INT NOT NULL DEFAULT 5,
    prix_unitaire DECIMAL(10,2) NOT NULL DEFAULT 0,
    fournisseur VARCHAR(150) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_stocks_alerte (quantite_stock, seuil_alerte)
) ENGINE=InnoDB;

-- ============================================================================
-- TABLE : caisses
-- ============================================================================
CREATE TABLE caisses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    type ENUM('ouverture','vente','depense','cloture') NOT NULL,
    montant DECIMAL(12,2) NOT NULL,
    mode_paiement ENUM('especes','carte','virement') NOT NULL DEFAULT 'especes',
    description TEXT NULL,
    utilisateur_id BIGINT UNSIGNED NOT NULL,
    session_id BIGINT UNSIGNED NULL, -- lien optionnel vers la session encaissée
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_caisses_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES personnel(id) ON DELETE RESTRICT,
    CONSTRAINT fk_caisses_session FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE SET NULL,
    INDEX idx_caisses_date (date),
    INDEX idx_caisses_type (type)
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- DONNÉES DE RÉFÉRENCE : tarifs (à titre indicatif, gérés côté application)
-- ============================================================================
-- Découverte enfant (5min)  : 900 DA
-- Sportive adulte (5min)    : 1 500 DA
-- Endurance (10min)         : 2 500 DA
-- Pack Groupe (10 pers)     : 14 000 DA
-- Abonnement mensuel        : 15 000 DA
