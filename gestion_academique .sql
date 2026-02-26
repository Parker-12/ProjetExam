-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 26 fév. 2026 à 12:12
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_academique`
--

-- --------------------------------------------------------

--
-- Structure de la table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `niveau_id` int(11) NOT NULL,
  `capacite` int(11) DEFAULT 50,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `classes`
--

INSERT INTO `classes` (`id`, `nom`, `niveau_id`, `capacite`, `created_at`) VALUES
(1, 'GL', 1, 50, '2026-02-09 16:45:43'),
(2, 'IAGE', 1, 50, '2026-02-09 16:45:43'),
(3, 'CYBER', 1, 50, '2026-02-09 16:45:43'),
(4, 'GL', 2, 50, '2026-02-09 16:45:43'),
(5, 'IAGE', 2, 50, '2026-02-09 16:45:43'),
(6, 'CYBER', 2, 50, '2026-02-09 16:45:43'),
(7, 'GL', 3, 50, '2026-02-09 16:45:43'),
(8, 'IAGE', 3, 50, '2026-02-09 16:45:43'),
(9, 'CYBER', 3, 50, '2026-02-09 16:45:43'),
(10, 'GL', 4, 50, '2026-02-09 16:45:43'),
(11, 'IAGE', 4, 50, '2026-02-09 16:45:43'),
(12, 'GL', 5, 50, '2026-02-09 16:45:43'),
(13, 'IAGE', 5, 50, '2026-02-09 16:45:43'),
(14, 'CYBER', 4, 50, '2026-02-09 16:45:43'),
(15, 'CYBER', 5, 50, '2026-02-09 16:45:43');

-- --------------------------------------------------------

--
-- Structure de la table `classe_module`
--

CREATE TABLE `classe_module` (
  `id` int(11) NOT NULL,
  `classe_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `classe_module`
--

INSERT INTO `classe_module` (`id`, `classe_id`, `module_id`, `created_at`) VALUES
(1, 4, 1, '2026-02-09 16:45:43'),
(2, 4, 2, '2026-02-09 16:45:43'),
(3, 4, 3, '2026-02-09 16:45:43'),
(4, 4, 4, '2026-02-09 16:45:43'),
(5, 4, 5, '2026-02-09 16:45:43'),
(6, 4, 6, '2026-02-09 16:45:43'),
(7, 4, 7, '2026-02-09 16:45:43');

-- --------------------------------------------------------

--
-- Structure de la table `etudiants`
--

CREATE TABLE `etudiants` (
  `id` int(11) NOT NULL,
  `matricule` varchar(12) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `date_naissance` date DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `classe_id` int(11) NOT NULL,
  `photo` varchar(255) DEFAULT 'default.jpg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `etudiants`
--

INSERT INTO `etudiants` (`id`, `matricule`, `nom`, `prenom`, `date_naissance`, `email`, `telephone`, `classe_id`, `photo`, `created_at`) VALUES
(1, 'L2GL001', 'DIOP', 'Moussa', '2004-05-15', 'moussa.diop@email.sn', '771234567', 4, 'default.jpg', '2026-02-09 16:45:43'),
(2, 'L2GL002', 'FALL', 'Fatou', '2004-08-22', 'fatou.fall@email.sn', '772345678', 4, 'default.jpg', '2026-02-09 16:45:43'),
(3, 'L2GL003', 'NDIAYE', 'Abdou', '2003-12-10', 'abdou.ndiaye@email.sn', '773456789', 4, 'default.jpg', '2026-02-09 16:45:43'),
(4, 'L2GL004', 'SARR', 'Aminata', '2004-03-18', 'aminata.sarr@email.sn', '774567890', 4, 'default.jpg', '2026-02-09 16:45:43'),
(5, 'L2GL005', 'BA', 'Ibrahima', '2004-07-25', 'ibrahima.ba@email.sn', '775678901', 4, 'default.jpg', '2026-02-09 16:45:43'),
(6, 'L2GL006', 'SECK', 'Ousmane', '2003-11-20', 'ousmane.seck@email.sn', '776789012', 4, 'default.jpg', '2026-02-15 20:53:09'),
(7, 'L2GL007', 'GUEYE', 'Mariama', '2004-01-12', 'mariama.gueye@email.sn', '777890123', 4, 'default.jpg', '2026-02-15 20:53:09'),
(8, 'L2GL008', 'MBAYE', 'Cheikh', '2003-09-05', 'cheikh.mbaye@email.sn', '778901234', 4, 'default.jpg', '2026-02-15 20:53:09'),
(9, 'L2GL009', 'DIALLO', 'Awa', '2004-06-30', 'awa.diallo@email.sn', '779012345', 4, 'default.jpg', '2026-02-15 20:53:09'),
(10, 'L2GL010', 'SOW', 'Pape', '2003-10-14', 'pape.sow@email.sn', '770123456', 4, 'default.jpg', '2026-02-15 20:53:09'),
(11, 'L2GL011', 'OUMAR', 'Kane', '2004-10-02', 'oumar.kane@email.sn', '773155012', 4, 'default.jpg', '2026-02-26 09:00:53');

-- --------------------------------------------------------

--
-- Structure de la table `evaluations`
--

CREATE TABLE `evaluations` (
  `id` int(11) NOT NULL,
  `etudiant_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `type_evaluation` enum('devoir','examen','tp') NOT NULL,
  `note` decimal(5,2) NOT NULL CHECK (`note` >= 0 and `note` <= 20),
  `date_evaluation` date NOT NULL,
  `commentaire` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `evaluations`
--

INSERT INTO `evaluations` (`id`, `etudiant_id`, `module_id`, `type_evaluation`, `note`, `date_evaluation`, `commentaire`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'devoir', 15.50, '2026-01-15', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(2, 1, 1, 'examen', 14.00, '2026-02-01', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(3, 1, 2, 'devoir', 13.00, '2026-01-20', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(4, 1, 2, 'examen', 12.50, '2026-02-05', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(5, 1, 3, 'devoir', 16.00, '2026-01-18', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(6, 2, 1, 'devoir', 17.00, '2026-01-15', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(7, 2, 1, 'examen', 16.50, '2026-02-01', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(8, 2, 2, 'devoir', 15.00, '2026-01-20', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(9, 2, 2, 'examen', 14.00, '2026-02-05', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(10, 2, 3, 'devoir', 18.00, '2026-01-18', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(11, 3, 1, 'devoir', 10.00, '2026-01-15', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(12, 3, 1, 'examen', 9.50, '2026-02-01', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(13, 3, 2, 'devoir', 11.00, '2026-01-20', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(14, 3, 2, 'examen', 10.50, '2026-02-05', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(15, 4, 1, 'devoir', 12.00, '2026-01-15', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(16, 4, 1, 'examen', 11.50, '2026-02-01', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(17, 4, 2, 'devoir', 13.50, '2026-01-20', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(18, 5, 1, 'devoir', 8.00, '2026-01-15', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(19, 5, 1, 'examen', 7.50, '2026-02-01', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(20, 5, 2, 'devoir', 9.00, '2026-01-20', NULL, '2026-02-09 16:45:43', '2026-02-09 16:45:43'),
(21, 6, 2, 'examen', 8.50, '2026-02-05', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(22, 6, 3, 'devoir', 10.00, '2026-01-18', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(23, 6, 3, 'examen', 7.00, '2026-02-10', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(24, 7, 2, 'examen', 12.00, '2026-02-05', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(25, 7, 3, 'devoir', 14.00, '2026-01-18', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(26, 7, 3, 'examen', 13.00, '2026-02-10', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(27, 8, 3, 'devoir', 9.00, '2026-01-18', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(28, 8, 3, 'examen', 8.50, '2026-02-10', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(29, 9, 2, 'examen', 15.00, '2026-02-05', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(30, 9, 3, 'devoir', 16.50, '2026-01-18', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(31, 9, 3, 'examen', 17.00, '2026-02-10', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(32, 10, 2, 'examen', 11.00, '2026-02-05', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(33, 10, 3, 'devoir', 12.50, '2026-01-18', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51'),
(34, 10, 3, 'examen', 13.00, '2026-02-10', NULL, '2026-02-15 21:07:51', '2026-02-15 21:07:51');

-- --------------------------------------------------------

--
-- Structure de la table `modules`
--

CREATE TABLE `modules` (
  `id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `coefficient` int(11) DEFAULT 1,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `modules`
--

INSERT INTO `modules` (`id`, `code`, `nom`, `coefficient`, `description`, `created_at`) VALUES
(1, 'PHP01', 'Programmation Web PHP', 3, NULL, '2026-02-09 16:45:43'),
(2, 'JS01', 'JavaScript Avance', 2, NULL, '2026-02-09 16:45:43'),
(3, 'BDD01', 'Bases de donnees', 3, NULL, '2026-02-09 16:45:43'),
(4, 'ALGO01', 'Algorithmique', 4, NULL, '2026-02-09 16:45:43'),
(5, 'WEB01', 'Développement Web', 2, NULL, '2026-02-09 16:45:43'),
(6, 'MATH01', 'Mathématiques pour l\'informatique', 3, NULL, '2026-02-09 16:45:43'),
(7, 'ANGLAIS01', 'Anglais technique', 2, NULL, '2026-02-09 16:45:43'),
(8, 'RESEAU01', 'Réseaux informatiques', 3, NULL, '2026-02-09 16:45:43'),
(9, 'SECUR01', 'Sécurité informatique', 3, NULL, '2026-02-09 16:45:43'),
(10, 'PROJ01', 'Gestion de projet', 2, NULL, '2026-02-09 16:45:43');

-- --------------------------------------------------------

--
-- Structure de la table `niveaux`
--

CREATE TABLE `niveaux` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `niveaux`
--

INSERT INTO `niveaux` (`id`, `nom`, `description`, `created_at`) VALUES
(1, 'Licence 1', 'Première année de Licence', '2026-02-09 16:45:43'),
(2, 'Licence 2', 'Deuxième année de Licence', '2026-02-09 16:45:43'),
(3, 'Licence 3', 'Troisième année de Licence', '2026-02-09 16:45:43'),
(4, 'Master 1', 'Première année de Master', '2026-02-09 16:45:43'),
(5, 'Master 2', 'Deuxième année de Master', '2026-02-09 16:45:43');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_classe_niveau` (`nom`,`niveau_id`),
  ADD KEY `niveau_id` (`niveau_id`);

--
-- Index pour la table `classe_module`
--
ALTER TABLE `classe_module`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_classe_module` (`classe_id`,`module_id`),
  ADD KEY `module_id` (`module_id`);

--
-- Index pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricule` (`matricule`),
  ADD KEY `idx_classe` (`classe_id`),
  ADD KEY `idx_matricule` (`matricule`);

--
-- Index pour la table `evaluations`
--
ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_etudiant` (`etudiant_id`),
  ADD KEY `idx_module` (`module_id`),
  ADD KEY `idx_type` (`type_evaluation`);

--
-- Index pour la table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_code` (`code`);

--
-- Index pour la table `niveaux`
--
ALTER TABLE `niveaux`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `classe_module`
--
ALTER TABLE `classe_module`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `etudiants`
--
ALTER TABLE `etudiants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `evaluations`
--
ALTER TABLE `evaluations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT pour la table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `niveaux`
--
ALTER TABLE `niveaux`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`niveau_id`) REFERENCES `niveaux` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `classe_module`
--
ALTER TABLE `classe_module`
  ADD CONSTRAINT `classe_module_ibfk_1` FOREIGN KEY (`classe_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `classe_module_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD CONSTRAINT `etudiants_ibfk_1` FOREIGN KEY (`classe_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `evaluations`
--
ALTER TABLE `evaluations`
  ADD CONSTRAINT `evaluations_ibfk_1` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluations_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
