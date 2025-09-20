-- Structure de base de données pour Afrik'Action - VERSION CORRIGÉE
-- Exécuter ce script via install.php ou directement dans phpMyAdmin

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS afrik_action CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE afrik_action;

-- Table des formations
CREATE TABLE IF NOT EXISTS formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    contenu LONGTEXT,
    prix DECIMAL(10,2) NOT NULL,
    duree VARCHAR(50),
    niveau ENUM('debutant', 'intermediaire', 'avance') DEFAULT 'debutant',
    image VARCHAR(255),
    date_debut DATE,
    date_fin DATE,
    places_disponibles INT DEFAULT 0,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table des étudiants
CREATE TABLE IF NOT EXISTS etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    date_naissance DATE,
    niveau_etude VARCHAR(50),
    profession VARCHAR(100),
    password_hash VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des inscriptions
CREATE TABLE IF NOT EXISTS inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    etudiant_id INT NOT NULL,
    formation_id INT NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('en_attente', 'confirmee', 'annulee') DEFAULT 'en_attente',
    FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE,
    FOREIGN KEY (formation_id) REFERENCES formations(id) ON DELETE CASCADE,
    UNIQUE KEY unique_inscription (etudiant_id, formation_id)
);

-- Table des paiements
CREATE TABLE IF NOT EXISTS paiements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inscription_id INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    methode_paiement VARCHAR(50),
    transaction_id VARCHAR(255),
    statut ENUM('en_attente', 'reussi', 'echoue', 'rembourse') DEFAULT 'en_attente',
    date_paiement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    recu_pdf VARCHAR(255),
    FOREIGN KEY (inscription_id) REFERENCES inscriptions(id) ON DELETE CASCADE
);

-- Table des administrateurs
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    role ENUM('super_admin', 'admin', 'moderateur') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Table des sessions (version corrigée)
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(128) PRIMARY KEY,
    user_id INT NOT NULL,
    user_type ENUM('etudiant', 'admin') NOT NULL,
    data TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL,
    INDEX idx_user (user_id, user_type)
);

-- Insertion de données de test
INSERT INTO formations (titre, description, prix, duree, niveau, places_disponibles) VALUES
('Développement Web Full Stack', 'Formation complète en développement web moderne', 150000, '6 mois', 'debutant', 20),
('Marketing Digital', 'Maîtrisez les stratégies de marketing en ligne', 100000, '3 mois', 'intermediaire', 15),
('Design Graphique', 'Création visuelle et design professionnel', 120000, '4 mois', 'debutant', 12);

INSERT INTO admins (username, email, password_hash, nom, prenom, role) VALUES
('admin', 'admin@afrikaction.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'Principal', 'super_admin');
-- Mot de passe par défaut: password
