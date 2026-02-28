-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 04 jan. 2026 à 02:06
-- Version du serveur : 8.0.31
-- Version de PHP : 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `test_comp_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `consommation_pieces`
--

DROP TABLE IF EXISTS `consommation_pieces`;
CREATE TABLE IF NOT EXISTS `consommation_pieces` (
  `id_consom` int NOT NULL AUTO_INCREMENT,
  `id_interv` int NOT NULL,
  `id_piece` int NOT NULL,
  `quantite` int NOT NULL,
  `cout_total` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id_consom`),
  KEY `id_interv` (`id_interv`),
  KEY `id_piece` (`id_piece`)
) ENGINE=MyISAM AUTO_INCREMENT=92 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `consommation_pieces`
--

INSERT INTO `consommation_pieces` (`id_consom`, `id_interv`, `id_piece`, `quantite`, `cout_total`) VALUES
(1, 1, 1, 2, '45777.00'),
(2, 1, 5, 3, '400.00'),
(3, 2, 2, 1, '258455.00'),
(4, 3, 3, 1, '4600.00'),
(5, 4, 6, 2, '369875.00'),
(6, 5, 1, 2, '0.00'),
(7, 6, 5, 1, '0.00'),
(8, 7, 2, 1, '0.00'),
(9, 8, 3, 1, '0.00'),
(10, 9, 6, 4, '0.00'),
(11, 10, 1, 2, '0.00'),
(12, 11, 5, 1, '0.00'),
(91, 81, 3, 2, '200.00'),
(90, 81, 3, 1, '100.00'),
(89, 80, 1, 1, '50.00'),
(88, 79, 2, 1, '30.00'),
(87, 79, 8, 1, '25.00'),
(86, 78, 1, 1, '50.00'),
(85, 78, 9, 2, '16.00'),
(84, 76, 10, 1, '15.00'),
(83, 75, 9, 1, '8.00'),
(82, 74, 9, 2, '16.00'),
(36, 12, 1, 2, '0.00'),
(37, 13, 1, 2, '0.00'),
(38, 13, 1, 2, '0.00'),
(39, 14, 1, 2, '0.00'),
(40, 14, 1, 2, '0.00'),
(41, 15, 1, 1, '50.00'),
(42, 16, 1, 1, '50.00'),
(43, 17, 1, 1, '50.00'),
(44, 18, 6, 1, '100.00'),
(45, 19, 6, 1, '100.00'),
(46, 20, 10, 1, '15.00'),
(47, 21, 10, 1, '15.00'),
(48, 22, 9, 1, '8.00'),
(49, 23, 9, 1, '8.00'),
(50, 24, 6, 1, '100.00'),
(51, 25, 9, 6, '48.00'),
(52, 26, 10, 11, '165.00'),
(53, 27, 1, 8, '400.00'),
(54, 28, 2, 3, '90.00'),
(55, 29, 9, 2, '16.00'),
(56, 30, 9, 2, '16.00'),
(57, 31, 10, 1, '15.00'),
(58, 32, 1, 3, '150.00'),
(59, 33, 1, 2, '100.00'),
(60, 34, 1, 2, '100.00'),
(61, 35, 1, 2, '100.00'),
(62, 36, 2, 1, '30.00'),
(63, 37, 11, 1, '100.00'),
(64, 38, 11, 3, '300.00'),
(65, 39, 11, 1, '100.00'),
(66, 40, 11, 1, '100.00'),
(67, 41, 1, 1, '50.00'),
(68, 42, 1, 1, '50.00'),
(69, 43, 1, 2, '100.00'),
(70, 44, 1, 4, '200.00'),
(71, 45, 11, 3, '300.00'),
(72, 46, 2, 1, '30.00'),
(73, 47, 2, 1, '30.00'),
(74, 48, 2, 1, '30.00'),
(75, 49, 2, 1, '30.00'),
(76, 50, 9, 3, '24.00'),
(77, 51, 2, 1, '30.00'),
(78, 52, 9, 5, '40.00'),
(79, 53, 9, 5, '40.00'),
(80, 54, 2, 1, '30.00'),
(81, 55, 2, 1, '30.00');

-- --------------------------------------------------------

--
-- Structure de la table `demandes_maintenance`
--

DROP TABLE IF EXISTS `demandes_maintenance`;
CREATE TABLE IF NOT EXISTS `demandes_maintenance` (
  `id_demande` int NOT NULL AUTO_INCREMENT,
  `id_equip` int NOT NULL,
  `date_demande` date DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `statut_demande` enum('OUVERTE','EN_COURS','CLOTUREE') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  PRIMARY KEY (`id_demande`),
  KEY `id_equip` (`id_equip`)
) ENGINE=MyISAM AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `demandes_maintenance`
--

INSERT INTO `demandes_maintenance` (`id_demande`, `id_equip`, `date_demande`, `description`, `statut_demande`) VALUES
(53, 8, '2026-01-01', 'testdemande2', 'CLOTUREE'),
(21, 1, '2025-12-27', 'testdemande1', 'CLOTUREE'),
(22, 1, '2025-12-29', 'test4 interventions', 'CLOTUREE'),
(23, 1, '2025-12-29', 'test5', 'CLOTUREE'),
(24, 2, '2025-12-29', 'test6', 'CLOTUREE'),
(45, 2, '2025-12-30', 'test7', 'OUVERTE'),
(46, 12, '2025-12-30', 'test8', 'CLOTUREE'),
(47, 7, '2025-12-31', 'test9', 'OUVERTE'),
(57, 2, '2026-01-03', 'tr', 'OUVERTE'),
(49, 1, '2026-01-14', 'eeeeeeeeee', 'OUVERTE'),
(56, 8, '2026-01-03', 'test', 'EN_COURS'),
(55, 8, '2026-01-03', 'test', 'CLOTUREE'),
(54, 1, '2025-12-11', 'test', 'CLOTUREE');

-- --------------------------------------------------------

--
-- Structure de la table `equipements`
--

DROP TABLE IF EXISTS `equipements`;
CREATE TABLE IF NOT EXISTS `equipements` (
  `id_equip` int NOT NULL AUTO_INCREMENT,
  `code_equip` varchar(50) DEFAULT NULL,
  `designation_equip` varchar(100) DEFAULT NULL,
  `date_mise_service_equip` date DEFAULT NULL,
  PRIMARY KEY (`id_equip`),
  UNIQUE KEY `code_equip` (`code_equip`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `equipements`
--

INSERT INTO `equipements` (`id_equip`, `code_equip`, `designation_equip`, `date_mise_service_equip`) VALUES
(1, 'EQ001', 'vannes', '2008-10-10'),
(2, 'EQ002', 'Tube en inox', '2024-09-15'),
(3, 'EQ003', 'injecteur', '2021-10-25'),
(4, 'EQ004', 'Pompe hydraulique', '2016-05-05'),
(5, 'EQ005', 'Elevateur', '2006-11-30'),
(6, 'EQ006', 'pompe mécanique', '2021-12-11'),
(7, 'EQ007', 'pince coupante', '2020-10-08'),
(8, 'EQ008', 'pompe electrique', '2022-01-17'),
(9, 'test1', 'test1', '2025-12-27'),
(10, 'test2', 'test2', '2025-12-28'),
(11, 'test3', 'test3', '2025-12-28'),
(12, 'EQ009', 'Pompe principale', '2025-12-30');

-- --------------------------------------------------------

--
-- Structure de la table `interventions`
--

DROP TABLE IF EXISTS `interventions`;
CREATE TABLE IF NOT EXISTS `interventions` (
  `id_interv` int NOT NULL AUTO_INCREMENT,
  `id_demande` int NOT NULL,
  `id_equip` int NOT NULL,
  `date_intervention` date NOT NULL,
  `type_intervention` varchar(100) NOT NULL,
  `cout` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_interv`),
  KEY `id_demande` (`id_demande`),
  KEY `fk_equipements` (`id_equip`)
) ENGINE=MyISAM AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `interventions`
--

INSERT INTO `interventions` (`id_interv`, `id_demande`, `id_equip`, `date_intervention`, `type_intervention`, `cout`) VALUES
(1, 1, 1, '2024-01-12', 'curative', '8745.00'),
(2, 2, 2, '2024-01-18', 'curative', '6585.00'),
(3, 3, 3, '2024-02-03', 'preventive', '14562225.00'),
(4, 4, 4, '2024-02-12', 'preventive', '50000.00'),
(5, 5, 5, '2024-02-22', 'preventive', '10000000.00'),
(6, 4, 0, '2025-12-30', 'curative', '100000.00'),
(7, 4, 0, '2025-12-30', 'curative', '2586.00'),
(72, 53, 0, '2026-01-01', 'curative', '0.00'),
(71, 53, 0, '2026-01-01', 'curative', '0.00'),
(73, 47, 8, '2026-01-03', 'curative', '0.00'),
(74, 47, 8, '2026-01-03', 'curative', '0.00'),
(75, 49, 12, '2026-01-03', 'curative', '0.00'),
(76, 57, 12, '2026-01-03', 'preventive', '0.00'),
(77, 47, 8, '2026-01-03', 'preventive', '0.00'),
(78, 47, 8, '2026-01-03', 'preventive', '0.00'),
(79, 57, 6, '2026-01-03', 'preventive', '0.00'),
(80, 57, 4, '2026-01-03', 'curative', '0.00'),
(81, 47, 3, '2026-01-03', 'curative', '0.00');

-- --------------------------------------------------------

--
-- Structure de la table `pieces`
--

DROP TABLE IF EXISTS `pieces`;
CREATE TABLE IF NOT EXISTS `pieces` (
  `id_piece` int NOT NULL AUTO_INCREMENT,
  `code_piece` varchar(50) DEFAULT NULL,
  `designation_piece` varchar(100) DEFAULT NULL,
  `prix_unit` decimal(10,2) NOT NULL,
  `stock_actuel` int NOT NULL,
  `seuil_alerte` int NOT NULL,
  PRIMARY KEY (`id_piece`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `pieces`
--

INSERT INTO `pieces` (`id_piece`, `code_piece`, `designation_piece`, `prix_unit`, `stock_actuel`, `seuil_alerte`) VALUES
(1, 'P001', 'Roulement', '50.00', 8, 7),
(2, 'P002', 'Courroie', '30.00', 13, 5),
(3, 'P003', 'Moteur', '100.00', 147, 2),
(4, 'P004', 'Capteur', '20.00', 25000, 1000),
(5, 'P005', 'Filtre', '40.00', 3000, 800),
(6, 'P006', 'Joint', '100.00', 1499, 200),
(7, 'P007', 'Carte électronique', '5.00', 20, 2),
(8, 'P008', 'Relais', '25.00', 119, 5),
(9, 'P009', 'Pompe', '8.00', 161, 29),
(10, 'P010', 'Ventilateur', '150.00', 43, 3),
(11, 'P011', 'test1', '5888.00', 0, 4),
(12, 'EQ111', 'EQOKOK', '500.00', 25, 20);

-- --------------------------------------------------------

--
-- Structure de la table `techniciens`
--

DROP TABLE IF EXISTS `techniciens`;
CREATE TABLE IF NOT EXISTS `techniciens` (
  `id_tech` int NOT NULL AUTO_INCREMENT,
  `nom_tech` varchar(100) DEFAULT NULL,
  `specialite` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_tech`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `techniciens`
--

INSERT INTO `techniciens` (`id_tech`, `nom_tech`, `specialite`) VALUES
(1, 'Fofana Yaya', 'Informatique'),
(2, 'Tuo kolo', 'Électrique'),
(3, 'Kouame jean', 'Automatisme'),
(4, 'koffi paul', 'Hydraulique'),
(5, 'Yao luc', 'Maintenance générale');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
