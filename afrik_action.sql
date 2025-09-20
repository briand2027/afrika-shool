-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 25 août 2025 à 14:11
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `afrik_action`
--

-- --------------------------------------------------------

--
-- Structure de la table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `role` enum('super_admin','admin','moderateur') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password_hash`, `nom`, `prenom`, `role`, `created_at`, `last_login`) VALUES
(1, 'admin', 'admin@afrikaction.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'Principal', 'super_admin', '2025-08-19 11:49:34', '2025-08-25 11:42:14');

-- --------------------------------------------------------

--
-- Structure de la table `etudiants`
--

CREATE TABLE `etudiants` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `adresse` text DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `niveau_etude` varchar(50) DEFAULT NULL,
  `profession` varchar(100) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `etudiants`
--

INSERT INTO `etudiants` (`id`, `nom`, `prenom`, `email`, `telephone`, `adresse`, `date_naissance`, `niveau_etude`, `profession`, `password_hash`, `created_at`) VALUES
(1, 'Agossa', 'John', 'nelsontossouvi235@gmail.com', '', NULL, NULL, NULL, NULL, '$2y$10$THfvjPZZArS.KWV0/gKBluqz96JVGC0UL/qdqGAN4DwlzEc0.tDlu', '2025-08-19 15:43:07'),
(2, 'tyytyyy', 'Nelson', 'nelsontossouvi@gmail.com', '', NULL, NULL, NULL, NULL, '$2y$10$378WE7GTw1ulY60klCcpXuHm9OF.DyHhM99ETAJPe8lK7EMXoq/me', '2025-08-19 15:48:32'),
(3, 'Tossouvi', 'Nelson', 'saizonouemeli@gmail.com', '333333', NULL, NULL, NULL, NULL, '$2y$10$Xb5xsVQxFc30CClXQTF6H.0LTr7n/3lekun8LFsZVe35H8WZarF62', '2025-08-25 11:25:49');

-- --------------------------------------------------------

--
-- Structure de la table `formations`
--

CREATE TABLE `formations` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `contenu` longtext DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `duree` varchar(50) DEFAULT NULL,
  `niveau` enum('debutant','intermediaire','avance') DEFAULT 'debutant',
  `image` varchar(255) DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `places_disponibles` int(11) DEFAULT 0,
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `formations`
--

INSERT INTO `formations` (`id`, `titre`, `description`, `contenu`, `prix`, `duree`, `niveau`, `image`, `date_debut`, `date_fin`, `places_disponibles`, `active`, `created_at`, `updated_at`) VALUES
(1, 'RECOUVREMENT DE CREANCES', 'Formation complète en développement web moderne ', NULL, 150000.00, '3 mois', 'debutant', 'logo.jpg', NULL, NULL, 20, 1, '2025-08-19 11:49:34', '2025-08-24 12:04:42'),
(2, 'Marketing Digital', 'Maîtrisez les stratégies de marketing en ligne', NULL, 100000.00, '3 mois', 'intermediaire', NULL, NULL, NULL, 15, 1, '2025-08-19 11:49:34', '2025-08-19 11:49:34'),
(3, 'Design Graphique', 'Création visuelle et design professionnel', NULL, 120000.00, '4 mois', 'debutant', NULL, NULL, NULL, 12, 1, '2025-08-19 11:49:34', '2025-08-19 11:49:34'),
(4, 'Développement Web Full Stack', 'Formation complète en développement web moderne', NULL, 150000.00, '6 mois', 'debutant', NULL, NULL, NULL, 20, 1, '2025-08-24 11:41:14', '2025-08-24 11:41:14'),
(5, 'Marketing Digital', 'Maîtrisez les stratégies de marketing en ligne', NULL, 100000.00, '3 mois', 'intermediaire', NULL, NULL, NULL, 15, 1, '2025-08-24 11:41:14', '2025-08-24 11:41:14'),
(6, 'Design Graphique', 'Création visuelle et design professionnel', NULL, 120000.00, '4 mois', 'debutant', NULL, NULL, NULL, 12, 1, '2025-08-24 11:41:14', '2025-08-24 11:41:14'),
(13, 'motion design', 'modelisation graphique 3D', 'sans importance', 320000.00, '1 ans', 'debutant', NULL, NULL, NULL, 10, 1, '2025-08-25 11:55:26', '2025-08-25 11:55:26');

-- --------------------------------------------------------

--
-- Structure de la table `inscriptions`
--

CREATE TABLE `inscriptions` (
  `id` int(11) NOT NULL,
  `etudiant_id` int(11) NOT NULL,
  `formation_id` int(11) NOT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp(),
  `statut` enum('en_attente','confirmee','annulee') DEFAULT 'en_attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `inscriptions`
--

INSERT INTO `inscriptions` (`id`, `etudiant_id`, `formation_id`, `date_inscription`, `statut`) VALUES
(1, 1, 3, '2025-08-19 15:43:07', 'en_attente'),
(2, 2, 1, '2025-08-19 15:48:32', 'confirmee'),
(3, 3, 3, '2025-08-25 11:25:49', 'confirmee');

-- --------------------------------------------------------

--
-- Structure de la table `paiements`
--

CREATE TABLE `paiements` (
  `id` int(11) NOT NULL,
  `inscription_id` int(11) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `methode_paiement` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `statut` enum('en_attente','reussi','echoue','rembourse') DEFAULT 'en_attente',
  `date_paiement` timestamp NOT NULL DEFAULT current_timestamp(),
  `recu_pdf` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `paiements`
--

INSERT INTO `paiements` (`id`, `inscription_id`, `montant`, `methode_paiement`, `transaction_id`, `statut`, `date_paiement`, `recu_pdf`) VALUES
(1, 2, 150000.00, 'mtn_money', 'TXN_1755618523_3560', 'reussi', '2025-08-19 15:48:43', NULL),
(2, 3, 120000.00, 'mtn_money', 'TXN_1756121159_5197', 'reussi', '2025-08-25 11:25:59', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(128) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_type` enum('etudiant','admin') NOT NULL,
  `data` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `formations`
--
ALTER TABLE `formations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `inscriptions`
--
ALTER TABLE `inscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_inscription` (`etudiant_id`,`formation_id`),
  ADD KEY `formation_id` (`formation_id`);

--
-- Index pour la table `paiements`
--
ALTER TABLE `paiements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inscription_id` (`inscription_id`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`,`user_type`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `etudiants`
--
ALTER TABLE `etudiants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `formations`
--
ALTER TABLE `formations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `inscriptions`
--
ALTER TABLE `inscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `paiements`
--
ALTER TABLE `paiements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `inscriptions`
--
ALTER TABLE `inscriptions`
  ADD CONSTRAINT `inscriptions_ibfk_1` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inscriptions_ibfk_2` FOREIGN KEY (`formation_id`) REFERENCES `formations` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `paiements`
--
ALTER TABLE `paiements`
  ADD CONSTRAINT `paiements_ibfk_1` FOREIGN KEY (`inscription_id`) REFERENCES `inscriptions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
