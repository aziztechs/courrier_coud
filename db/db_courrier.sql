-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 15 jan. 2026 à 09:10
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
-- Base de données : `db_courrier`
--

-- --------------------------------------------------------

--
-- Structure de la table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `action` varchar(255) NOT NULL,
  `activity_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `activity_log`
--

INSERT INTO `activity_log` (`id`, `username`, `action`, `activity_date`) VALUES
(1, 'aziz', 'Tentative de connexion échouée', '2025-07-05 11:23:55'),
(2, 'aziz', 'Connexion réussie', '2025-07-05 11:24:54'),
(3, 'souleye', 'Connexion réussie', '2025-07-05 12:52:03'),
(4, 'souleye', 'Connexion réussie', '2025-07-06 18:23:02'),
(5, 'souleye', 'Connexion réussie', '2025-07-06 19:02:55'),
(6, 'souleye', 'Connexion réussie', '2025-07-06 19:08:09'),
(7, 'souleye', 'Connexion réussie', '2025-07-07 07:31:36'),
(8, 'souleye', 'Connexion réussie', '2025-07-07 08:59:27'),
(9, 'aziz', 'Connexion réussie', '2025-07-07 09:03:43'),
(10, 'souleye', 'Connexion réussie', '2025-07-07 10:09:10'),
(11, 'coumba', 'Connexion réussie', '2025-07-10 07:23:09'),
(12, 'coumba', 'Connexion réussie', '2025-07-10 07:30:31'),
(13, 'coumba', 'Connexion réussie', '2025-07-10 07:34:44'),
(14, 'coumba', 'Connexion réussie', '2025-07-10 07:36:35'),
(15, 'souleye', 'Connexion réussie', '2025-07-10 13:40:04'),
(16, 'souleye', 'Connexion réussie', '2025-07-12 14:20:35'),
(17, 'administrateur', 'Connexion réussie', '2025-07-15 19:30:42'),
(18, 'souleye', 'Connexion réussie', '2025-07-15 19:31:17'),
(19, 'administrateur', 'Connexion réussie', '2025-07-15 19:35:25'),
(20, 'madiagne', 'Connexion réussie', '2025-07-16 11:19:21'),
(21, 'madiagne', 'Connexion réussie', '2025-07-16 11:27:26'),
(22, 'madiagne', 'Connexion réussie', '2025-07-16 12:16:02'),
(23, 'assistantecsa', 'Tentative de connexion échouée', '2025-07-16 12:48:18'),
(24, 'assistantecsa', 'Tentative de connexion échouée', '2025-07-16 12:51:39'),
(25, 'csa', 'Connexion réussie', '2025-07-16 12:53:39'),
(26, 'csa', 'Connexion réussie', '2025-07-16 12:54:45'),
(27, 'madiagne', 'Connexion réussie', '2025-07-16 22:02:23'),
(28, 'souleye', 'Tentative de connexion échouée', '2025-07-16 22:11:16'),
(29, 'souleymane', 'Connexion réussie', '2025-07-16 22:11:47'),
(30, 'souleymane', 'Connexion réussie', '2025-07-16 22:20:48'),
(31, 'administrateur', 'Connexion réussie', '2025-07-17 08:05:06'),
(32, 'assistantecsa', 'Tentative de connexion échouée', '2025-07-17 08:08:25'),
(33, 'csa', 'Connexion réussie', '2025-07-17 08:09:36'),
(34, 'administrateur', 'Connexion réussie', '2025-07-18 12:53:05'),
(35, 'csa', 'Connexion réussie', '2025-07-18 12:56:19'),
(36, 'administrateur', 'Connexion réussie', '2025-07-18 13:15:21'),
(37, 'csa', 'Connexion réussie', '2025-07-18 13:36:24'),
(38, 'souleymane', 'Connexion réussie', '2025-07-18 13:59:01'),
(39, 'sam', 'Connexion réussie', '2025-07-18 14:06:21'),
(40, 'csa', 'Connexion réussie', '2025-07-18 14:35:57'),
(41, 'souleymane', 'Connexion réussie', '2025-07-18 15:03:27'),
(42, 'CSA', 'Connexion réussie', '2025-07-18 15:05:44'),
(43, 'CSA', 'Connexion réussie', '2025-07-18 15:10:28'),
(44, 'souleymane', 'Connexion réussie', '2025-07-18 15:28:15'),
(45, 'csa', 'Connexion réussie', '2025-07-18 15:30:49'),
(46, 'csa', 'Tentative de connexion échouée', '2025-07-18 21:46:53'),
(47, 'assistantecsa', 'Connexion réussie', '2025-07-18 21:47:16'),
(48, 'csa', 'Tentative de connexion échouée', '2025-07-19 07:09:59'),
(49, 'ASSISTANTECSA', 'Connexion réussie', '2025-07-19 07:29:42'),
(50, 'csa', 'Tentative de connexion échouée (utilisateur inexistant)', '2025-07-20 09:55:09'),
(51, 'assistantecsa', 'Connexion réussie', '2025-07-20 09:55:27'),
(52, 'csa', 'Tentative de connexion échouée (utilisateur inexistant)', '2025-07-20 09:56:48'),
(53, 'souleymane', 'Connexion réussie', '2025-07-20 10:14:43'),
(54, 'souleymane', 'Connexion réussie', '2025-07-20 10:36:33'),
(55, 'assistantecsa', 'Connexion réussie', '2025-07-20 11:23:10'),
(56, 'souleymane', 'Connexion réussie', '2025-07-20 11:31:06'),
(57, 'assistantecsa', 'Connexion réussie', '2025-07-20 11:31:54'),
(58, 'souleymane', 'Connexion réussie', '2025-07-20 11:33:26'),
(59, 'assistantecsa', 'Connexion réussie', '2025-07-20 11:35:20'),
(60, 'assistantecsa', 'Connexion réussie', '2025-07-20 11:59:24'),
(61, 'assistantecsa', 'Connexion réussie', '2025-07-20 12:00:07'),
(62, 'assistantecsa', 'Connexion réussie', '2025-07-20 12:20:52'),
(63, 'souleymane', 'Connexion réussie', '2025-07-20 12:24:01'),
(64, 'assistantecsa', 'Connexion réussie', '2025-07-20 12:30:57'),
(65, 'assistantecsa', 'Connexion réussie', '2025-07-20 13:46:43'),
(66, 'assistantecsa', 'Connexion réussie', '2025-07-20 14:34:01'),
(67, 'assistantecsa', 'Connexion réussie', '2025-07-22 11:09:00'),
(68, 'madiagne', 'Connexion réussie', '2025-07-22 11:39:44'),
(69, 'assistantecsa', 'Connexion réussie', '2025-07-22 11:49:55'),
(70, 'assistantecsa', 'Connexion réussie', '2025-07-22 11:50:29'),
(71, 'assistantecsa', 'Connexion réussie', '2025-07-22 11:57:08'),
(72, 'administrateur', 'Connexion réussie', '2025-07-22 11:58:36'),
(73, 'assistantecsa', 'Connexion réussie', '2025-07-22 12:03:19'),
(74, 'administrateur', 'Connexion réussie', '2025-07-22 12:04:14'),
(75, 'assistantecsa', 'Connexion réussie', '2025-07-22 12:06:27'),
(76, 'administrateur', 'Connexion réussie', '2025-07-22 12:10:57'),
(77, 'madiagne', 'Connexion réussie', '2025-07-24 09:47:18'),
(78, 'assistantecsa', 'Connexion réussie', '2025-07-24 10:06:16'),
(79, 'madiagne', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-07-24 10:07:21'),
(80, 'madiagne', 'Connexion réussie', '2025-07-24 10:07:43'),
(81, 'COUMBA', 'Connexion réussie', '2025-07-24 10:10:41'),
(82, 'COUMBA', 'Connexion réussie', '2025-07-24 10:11:52'),
(83, 'COUMBA', 'Connexion réussie', '2025-07-24 10:12:42'),
(84, 'COUMBA', 'Connexion réussie', '2025-07-24 10:13:50'),
(85, 'madiagne', 'Connexion réussie', '2025-07-24 10:15:27'),
(86, 'COUMBA', 'Connexion réussie', '2025-07-24 10:17:21'),
(87, 'madiagne', 'Connexion réussie', '2025-07-24 10:18:37'),
(88, 'madiagne', 'Connexion réussie', '2025-07-24 10:27:00'),
(89, 'madiagne', 'Connexion réussie', '2025-07-24 11:08:10'),
(90, 'madiagne', 'Connexion réussie', '2025-07-24 11:08:38'),
(91, 'madiagne', 'Connexion réussie', '2025-07-24 11:09:58'),
(92, 'COUMBA', 'Connexion réussie', '2025-07-24 11:10:35'),
(93, 'madiagne', 'Connexion réussie', '2025-07-24 11:12:17'),
(94, 'assistantecsa', 'Connexion réussie', '2025-07-24 11:13:22'),
(95, 'madiagne', 'Connexion réussie', '2025-07-24 11:14:02'),
(96, 'aaziz', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-21 09:52:02'),
(97, 'csa', 'Tentative de connexion échouée (utilisateur inexistant)', '2025-10-21 09:52:21'),
(98, 'csa', 'Tentative de connexion échouée (utilisateur inexistant)', '2025-10-21 10:11:26'),
(99, 'assistantecsa', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-21 10:11:36'),
(100, 'souleye', 'Tentative de connexion échouée (utilisateur inexistant)', '2025-10-21 10:12:02'),
(101, 'madiagne', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-21 10:12:29'),
(102, 'Souleye', 'Tentative de connexion échouée (utilisateur inexistant)', '2025-10-21 10:13:44'),
(103, 'aziz', 'Tentative de connexion échouée (utilisateur inexistant)', '2025-10-21 10:13:54'),
(104, 'diophameth', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-21 10:18:10'),
(105, 'aaziz', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-21 10:25:23'),
(106, 'aaziz', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-21 10:40:11'),
(107, 'aaziz', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-21 10:43:54'),
(108, 'aaziz', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-21 10:46:24'),
(109, 'aaziz', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-21 10:46:49'),
(110, 'aaziz', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-21 10:48:40'),
(111, 'aaziz', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-21 11:01:25'),
(112, 'aaziz', 'Connexion réussie', '2025-10-21 11:14:40'),
(113, 'madiagne', 'Connexion réussie', '2025-10-21 11:20:34'),
(114, 'bcassistant', 'Connexion réussie', '2025-10-21 11:27:15'),
(115, 'aaziz', 'Connexion réussie', '2025-10-22 13:13:34'),
(116, 'madiagne', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-23 09:15:32'),
(117, 'madiagne', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-23 09:15:59'),
(118, 'aaziz', 'Connexion réussie', '2025-10-23 09:16:20'),
(119, 'aaziz', 'Connexion réussie', '2025-10-23 09:23:24'),
(120, 'aaziz', 'Connexion réussie', '2025-10-23 10:01:20'),
(121, 'aaziz', 'Connexion réussie', '2025-10-23 10:31:55'),
(122, 'aaziz', 'Connexion réussie', '2025-10-23 10:40:34'),
(123, 'administrateur', 'Utilisateur supprimé', '2025-10-23 11:00:53'),
(124, 'assistantecsa', 'Utilisateur supprimé', '2025-10-23 11:01:00'),
(125, 'diophameth', 'Utilisateur supprimé', '2025-10-23 11:01:42'),
(126, 'aaziz', 'Utilisateur supprimé', '2025-10-23 11:01:48'),
(127, 'csasecretariat', 'Utilisateur supprimé', '2025-10-23 11:01:55'),
(128, 'coumba', 'Utilisateur supprimé', '2025-10-23 12:05:48'),
(129, 'aaziz', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-23 12:24:11'),
(130, 'aaziz', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-23 12:24:52'),
(131, 'aaziz', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-23 12:25:11'),
(132, 'aziz', 'Tentative de connexion échouée (utilisateur inexistant)', '2025-10-23 12:26:16'),
(133, 'souleye', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-23 12:33:05'),
(134, 'souleymane', 'Connexion réussie', '2025-10-23 12:38:45'),
(135, 'madiagne', 'Connexion réussie', '2025-10-23 12:40:17'),
(136, 'bcassistant', 'Utilisateur supprimé', '2025-10-23 12:40:39'),
(137, 'souleye', 'Utilisateur supprimé', '2025-10-23 12:40:51'),
(138, 'aaziz', 'Tentative de connexion échouée (utilisateur inexistant)', '2025-10-24 10:32:46'),
(139, 'madiagne', 'Connexion réussie', '2025-10-24 10:34:39'),
(140, 'madiagne', 'Connexion réussie', '2025-10-24 11:20:40'),
(141, 'madiagne', 'Connexion réussie', '2025-10-30 08:51:56'),
(142, 'madiagne', 'Connexion réussie', '2025-10-30 09:01:56'),
(143, 'madiagne', 'Connexion réussie', '2025-10-30 09:02:42'),
(144, 'madiagne', 'Connexion réussie', '2025-10-30 09:12:31'),
(145, 'madiagne', 'Utilisateur modifié', '2025-10-30 09:18:19'),
(146, 'madiagne', 'Connexion réussie', '2025-10-30 09:21:56'),
(147, 'madiagne', 'Connexion réussie', '2025-10-30 09:23:39'),
(148, 'csa', 'Tentative de connexion échouée (mot de passe incorrect)', '2025-10-30 11:30:54'),
(149, 'csa', 'Connexion réussie', '2025-10-30 11:34:51'),
(150, 'madiagne', 'Connexion réussie', '2025-11-10 08:28:57'),
(151, 'csa', 'Connexion réussie', '2025-11-10 08:36:48'),
(152, 'csa', 'Tentative de connexion échouée', '2025-11-10 08:56:05'),
(153, 'csa', 'Connexion réussie', '2025-11-10 08:56:17'),
(154, 'aaziz', 'Connexion réussie', '2025-12-12 10:05:07'),
(155, 'souleymane', 'Connexion réussie', '2025-12-12 10:06:40'),
(156, 'madiagne', 'Connexion réussie', '2025-12-12 10:07:39'),
(157, 'csa', 'Connexion réussie', '2025-12-12 10:08:12'),
(158, 'csa', 'Connexion réussie', '2025-12-15 14:38:33'),
(159, 'ameth', 'Tentative de connexion échouée (utilisateur inexistant)', '2025-12-19 07:50:50'),
(160, 'ameth', 'Tentative de connexion échouée (utilisateur inexistant)', '2025-12-19 07:50:56'),
(161, 'csa', 'Connexion réussie', '2025-12-19 07:51:11'),
(162, 'csa', 'Connexion réussie', '2025-12-19 08:23:31'),
(163, 'csa', 'Connexion réussie', '2025-12-26 11:42:53'),
(164, 'aaziz', 'Connexion réussie', '2025-12-26 11:44:48'),
(165, 'csa', 'Connexion réussie', '2025-12-26 13:26:56'),
(166, 'csa', 'Connexion réussie', '2026-01-06 08:52:00'),
(167, 'csa', 'Connexion réussie', '2026-01-06 09:00:14'),
(168, 'csa', 'Connexion réussie', '2026-01-06 09:04:15'),
(169, 'csa', 'Connexion réussie', '2026-01-07 06:19:45'),
(170, 'csa', 'Connexion réussie', '2026-01-07 06:40:41'),
(171, 'csa', 'Connexion réussie', '2026-01-07 06:45:50'),
(172, 'aaziz', 'Connexion réussie', '2026-01-07 06:46:26'),
(173, 'souleymane', 'Connexion réussie', '2026-01-07 07:01:22'),
(174, 'madiagne', 'Connexion réussie', '2026-01-07 07:05:02'),
(175, 'madiagne', 'Connexion réussie', '2026-01-07 10:03:00'),
(176, 'madiagne', 'Connexion réussie', '2026-01-07 10:13:13');

-- --------------------------------------------------------

--
-- Structure de la table `archive`
--

CREATE TABLE `archive` (
  `id_archive` int(11) NOT NULL,
  `type_archivage` enum('depart','decision','attestation','note_service','etat_paiement','etat_salaire','remboursement','circulaire','note_information','autorisation_engagement','bordereau','autre_valeur1','autre_valeur2') NOT NULL,
  `num_correspondance` varchar(100) NOT NULL,
  `pdf_archive` varchar(255) NOT NULL,
  `date_archivage` datetime NOT NULL DEFAULT current_timestamp(),
  `commentaire` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `archive`
--

INSERT INTO `archive` (`id_archive`, `type_archivage`, `num_correspondance`, `pdf_archive`, `date_archivage`, `commentaire`) VALUES
(1, 'etat_paiement', 'COR-2025-001', 'archives/6876899e3d9b1_2017_math.pdf', '2025-07-15 17:02:22', 'Etude et avis'),
(2, 'attestation', 'COR-2025-002', 'archives/68768d1cb2287_HYDROGRAPHIE_DU_SENEGAL.pdf', '2025-07-15 17:17:16', 'DDDDD');

-- --------------------------------------------------------

--
-- Structure de la table `courrier`
--

CREATE TABLE `courrier` (
  `id_courrier` int(11) NOT NULL,
  `Numero_Courrier` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `Objet` text NOT NULL,
  `pdf` varchar(255) NOT NULL,
  `Nature` enum('arrive','depart') NOT NULL,
  `Type` enum('interne','externe') NOT NULL,
  `Expediteur` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `courrier`
--

INSERT INTO `courrier` (`id_courrier`, `Numero_Courrier`, `date`, `Objet`, `pdf`, `Nature`, `Type`, `Expediteur`) VALUES
(30, 'COUR-2025-001', '2025-07-05', 'OOOOOOOOOOOOOOOO', '../../uploads/courriers/6868f1d5b92cb_constructions.pdf', 'arrive', 'interne', 'Aziz'),
(31, 'COUR-2025-002', '2025-07-03', 'demande d\'aide', '../../uploads/courriers/6868f1bcf3782_anglais-5e.pdf', 'depart', 'interne', 'issa sarr'),
(32, 'COUR-2025-003', '2025-07-05', 'RECLASSEMENT', '../../uploads/courriers/6868f2a79fd2b_mails.pdf', 'depart', 'interne', 'ASSANE FALL'),
(33, 'COUR-2025-060', '2025-07-04', 'AAAAAAA', 'sdbbn.pdf', 'arrive', 'interne', 'BBBBBBBB'),
(34, 'COUR-2025-061', '2025-07-05', 'TTTTT', '../../uploads/courriers/6868f35db4764_ticket_caisse.pdf', 'arrive', 'interne', 'FFFFFF'),
(35, 'COUR-2025-062', '2025-07-05', 'remboursement', '../../uploads/courriers/686908b96fa7f_CORRIGES-CAHIER-EXERCICES-anglais.pdf', 'depart', 'interne', 'Abdou Aziz NDIAYE'),
(36, 'COUR-2025-063', '2025-07-05', 'BJHJHK', '../../uploads/courriers/686919083b2b5_Untitled.pdf', 'arrive', 'interne', 'Astou '),
(37, 'COUR-2025-064', '2025-07-05', 'SCSCS', '../../uploads/courriers/68691b5c6de10_constructions.pdf', 'arrive', 'interne', 'Aziz'),
(38, 'COUR-2025-067', '2025-07-05', 'DEMANDE D\'EMPLOI', '../../uploads/courriers/68691c0b9df8a_buildings.pdf', 'arrive', 'externe', 'Aziz'),
(39, 'COUR-2025-604', '2025-07-15', 'DEMANDE D\'AVANCEMENT', '../../uploads/courriers/687624a18a31f_2017_math.pdf', 'arrive', 'interne', 'issa sarr'),
(40, 'COUR-2025-068', '2025-07-15', 'DELIVERANCE', '../../uploads/courriers/687634d0978d1_MAIL INVITATION.pdf', 'arrive', 'interne', 'HAMETH DIOP'),
(41, 'COUR-2025-399', '2025-10-23', 'DEMANDE D\'AIDE', '../../uploads/courriers/68fa23c92df0f_Python Base Logique Pdf.pdf', 'arrive', 'interne', 'DA');

-- --------------------------------------------------------

--
-- Structure de la table `courriercsa`
--

CREATE TABLE `courriercsa` (
  `id_courriercsa` int(11) NOT NULL,
  `Numero_Courrier` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `Objet` text NOT NULL,
  `pdf` varchar(255) NOT NULL,
  `Nature` enum('arrive','depart') NOT NULL,
  `Type` enum('interne','externe') NOT NULL,
  `Expediteur` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `courriercsa`
--

INSERT INTO `courriercsa` (`id_courriercsa`, `Numero_Courrier`, `date`, `Objet`, `pdf`, `Nature`, `Type`, `Expediteur`) VALUES
(1, 'COUR-2025-001', '2025-07-05', 'OOOOOOOOOOOOOOOO', '../../uploads/courriers/6868f1d5b92cb_constructions.pdf', 'arrive', 'interne', 'Aziz'),
(2, 'COUR-2025-002', '2025-07-03', 'demande d\'aide', '../../uploads/courriers/6868f1bcf3782_anglais-5e.pdf', 'depart', 'interne', 'issa sarr'),
(3, 'COUR-2025-003', '2025-07-05', 'RECLASSEMENT', '../../uploads/courriers/6868f2a79fd2b_mails.pdf', 'depart', 'interne', 'ASSANE FALL'),
(4, 'COUR-2025-012', '2025-07-22', 'traitement', '../../uploads/courriers/687f76b08bc7a_buildings (1).pdf', 'arrive', 'externe', 'Astou '),
(5, 'COUR-2026-001', '2026-01-07', 'INFORMATION', '../../uploads/courriers/695dfec347871_fascicule_de_maths_3e.pdf', 'arrive', 'interne', 'MONSIEUR');

-- --------------------------------------------------------

--
-- Structure de la table `departement`
--

CREATE TABLE `departement` (
  `id_departement` int(11) NOT NULL,
  `Nom_dept` enum('CSA','AC','DCH','DMG','DSAS','DRU','DCU','DACS','DE','DI','DST','DB','BAP','DA','CONSEILLER','A_P','A_I','C_C','C_C_I','CEL_S_C_Q','CELL_JURI','CELL_PASS_MAR','C_C','U_S','C_M','BAD','B_C') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `departement`
--

INSERT INTO `departement` (`id_departement`, `Nom_dept`) VALUES
(1, 'CSA'),
(2, 'AC'),
(3, 'DCH');

-- --------------------------------------------------------

--
-- Structure de la table `facture`
--

CREATE TABLE `facture` (
  `id_facture` int(11) NOT NULL,
  `date_arrive` date NOT NULL,
  `numero_courrier` varchar(50) NOT NULL,
  `expediteur` varchar(100) NOT NULL,
  `numero_facture` varchar(50) NOT NULL,
  `decade` varchar(255) DEFAULT NULL,
  `montant_ttc` decimal(10,2) NOT NULL,
  `type_facture` varchar(30) NOT NULL,
  `facture_pdf` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `facture`
--

INSERT INTO `facture` (`id_facture`, `date_arrive`, `numero_courrier`, `expediteur`, `numero_facture`, `decade`, `montant_ttc`, `type_facture`, `facture_pdf`) VALUES
(29, '2025-06-27', 'COUR-2025-010', 'FATIMA', 'FACT-2025-010', 'Du 10-01-2023 au 10-06-2023', 4500000.00, 'Eau', 'facture_685f114df1b855.58631284.pdf'),
(30, '2024-01-25', 'COUR-2025-011', 'AA', 'FACT-2025-011', 'Du 10-01-2023 au 10-06-2023', 78000000.00, 'Restaurant', 'facture_685f128522a971.23061501.pdf'),
(32, '2025-06-28', 'COUR-2025-012', 'Abdou Aziz NDIAYE', 'FACT-2025-012', 'Du 10-01-2023 au 10-06-2023', 7890890.00, 'Internet', 'facture_685f1644b2cfb1.14671411.pdf'),
(33, '2025-06-28', 'COUR-2025-013', 'AA', 'FACT-2025-013', 'Du 10-01-2023 au 10-06-2023', 30000000.00, 'Restaurant', 'facture_685f1a9aa06dc2.28364388.pdf'),
(34, '2025-06-28', 'COUR-2025-014', 'ASSANE FALL', 'FACT-2025-01', 'Du 09-05-2022 au 10-01-2023', 25000000.00, 'Eau', 'facture_685f31866815d6.91557052.pdf'),
(36, '2025-06-28', 'COUR-2025-018', 'AA', 'FACT-2025-018', 'Du 09-03-2025 au 10-09-2025', 13000000.00, 'Téléphone', 'facture_685f36afba8247.56649032.pdf'),
(37, '2025-06-28', 'COUR-2025-019', 'Amadou NDIAYE', 'FACT-2025-019', 'Du 09-05-2022 au 10-01-2023', 1000000.00, 'Internet', 'facture_685fda45e7c538.64464758.pdf'),
(38, '2025-06-28', 'COUR-2025-020', 'Coumba diop', 'FACT-2025-020', 'Du 09-05-2022 au 10-01-2023', 38000000.00, 'Electricité', 'facture_685fe221afe2e5.50666131.pdf'),
(39, '2025-07-01', 'COUR-2025-598', 'Astou Seye', 'FACT-2025-598', 'Du 01-01-2025 au 31-01-2025', 12000000.00, 'Internet', 'facture_6864f663121be4.53405560.pdf'),
(40, '2025-07-02', 'COUR-2025-800', 'ASSANE FALL', 'FACT-2025-800', 'Du 01-01-2025 au 31-01-2025', 12000000.00, 'Téléphone', 'facture_686509d1bda3d6.32777059.pdf');

-- --------------------------------------------------------

--
-- Structure de la table `imputation`
--

CREATE TABLE `imputation` (
  `id_imputation` int(11) NOT NULL,
  `id_courrier` int(11) NOT NULL,
  `Instruction` enum('Accord','M''en parler','Etude et Avis','Pour réponse','Me voir avec','Pour suivi','Suite à donner','Transmission','Pour information','Pour traitement','Classement','Diffusion') DEFAULT NULL,
  `departement` varchar(255) DEFAULT NULL,
  `date_impu` date NOT NULL DEFAULT current_timestamp(),
  `instruction_personnalisee` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `imputation`
--

INSERT INTO `imputation` (`id_imputation`, `id_courrier`, `Instruction`, `departement`, `date_impu`, `instruction_personnalisee`) VALUES
(185, 116, '', 'DI', '2024-11-03', 'Veulliez Venir'),
(192, 116, 'Pour traitement', 'AC', '2024-11-06', NULL),
(194, 117, 'Transmission', 'AC', '2024-11-10', NULL),
(195, 117, '', 'C_C_I', '2024-11-10', 'YUP_YUP'),
(198, 117, 'Transmission', 'CONSEILLER', '2024-11-13', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `suivi`
--

CREATE TABLE `suivi` (
  `id_suivi` int(11) NOT NULL,
  `Instruction` varchar(255) DEFAULT NULL,
  `Statut` varchar(255) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_imputation` int(11) DEFAULT NULL,
  `date_suivi` date NOT NULL DEFAULT current_timestamp(),
  `pdf` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `suivi`
--

INSERT INTO `suivi` (`id_suivi`, `Instruction`, `Statut`, `id_user`, `id_imputation`, `date_suivi`, `pdf`) VALUES
(119, 'Veulliez Venir', 'rez', 4, 185, '2024-11-10', '672bcb0bae167_6727d3ad189da_6727d1222002e_6721fcfd99043_SENUM_DEX_DSM_RAPPORT_CAMPUS_SOCIAL_ESP_COUD.pdf'),
(130, 'YUP_YUP', 'C\'est moi', 3, 195, '2024-11-10', '67312dbba931e_6730ccb360507_672bcb0bae167_6727d3ad189da_6727d1222002e_6721fcfd99043_SENUM_DEX_DSM_RAPPORT_CAMPUS_SOCIAL_ESP_COUD.pdf'),
(131, 'YUP_YUP', 'encore', 3, 195, '2024-11-13', '67312dee786b7_67312dbba931e_6730ccb360507_672bcb0bae167_6727d3ad189da_6727d1222002e_6721fcfd99043_SENUM_DEX_DSM_RAPPORT_CAMPUS_SOCIAL_ESP_COUD.pdf');

-- --------------------------------------------------------

--
-- Structure de la table `suivi_courrier`
--

CREATE TABLE `suivi_courrier` (
  `id_suivi` int(11) NOT NULL,
  `id_courrier` int(11) NOT NULL,
  `destinataire` varchar(100) NOT NULL,
  `statut_1` varchar(255) DEFAULT NULL,
  `statut_2` varchar(255) DEFAULT NULL,
  `statut_3` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `suivi_courrier`
--

INSERT INTO `suivi_courrier` (`id_suivi`, `id_courrier`, `destinataire`, `statut_1`, `statut_2`, `statut_3`) VALUES
(3, 40, 'Directeur', 'AC, C_C_I, CONSEILLER', 'C_COOP, AC', 'CHRONO'),
(5, 38, 'DG', 'ACP, DI', '', ''),
(6, 37, 'Directeur', 'CSA, DST', 'ACP', ''),
(8, 35, 'Directeur', 'ACP, DST', 'ACP', ''),
(9, 41, 'directeur', 'CSA, ACP, DST', 'ACP, CELL_S_C_Q', ''),
(10, 39, 'csa', 'DI', '', '');

-- --------------------------------------------------------

--
-- Structure de la table `suivi_courriercsa`
--

CREATE TABLE `suivi_courriercsa` (
  `id_suivi` int(11) NOT NULL,
  `id_courriercsa` int(11) NOT NULL,
  `destinataire` varchar(100) NOT NULL,
  `statut_1` varchar(255) DEFAULT NULL,
  `statut_2` varchar(255) DEFAULT NULL,
  `statut_3` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `suivi_courriercsa`
--

INSERT INTO `suivi_courriercsa` (`id_suivi`, `id_courriercsa`, `destinataire`, `statut_1`, `statut_2`, `statut_3`) VALUES
(1, 3, 'DG', 'CSA', '', ''),
(4, 2, 'csa', 'DA', '', ''),
(5, 4, 'directeur', 'CSA, DI', 'DA', ''),
(6, 1, 'csa', 'DA', '', '');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `Nom` varchar(255) NOT NULL,
  `Prenom` varchar(255) NOT NULL,
  `Username` varchar(255) NOT NULL,
  `Actif` tinyint(1) NOT NULL DEFAULT 1,
  `Password` varchar(255) NOT NULL,
  `Fonction` enum('assistant_courrier','chef_courrier','directeur','superadmin','secretariat_service_social','secretariat_csa','secretariat_budget') DEFAULT NULL,
  `subrole` enum('AC','DI','CELL_S_C_Q','CELL_PASS_MAR','A_I','A_P','C_C_I','C_COOP','C_COM','CELL_JURI','U_S','B_C','BAD','BAP','DB','DE','DST','DACS','DCU','DRU','DSAS','DMG','DCH','CSA','CONSEILLER') DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `Matricule` varchar(255) DEFAULT NULL,
  `Tel` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id_user`, `Nom`, `Prenom`, `Username`, `Actif`, `Password`, `Fonction`, `subrole`, `email`, `Matricule`, `Tel`) VALUES
(33, 'DIOUF', 'Souleymane', 'souleymane', 1, '$2y$12$ToVp5hNt4ICKC6g9z71eJuOR.wkMpdvIjA00r/EKNz57U0pUnQVHK', 'chef_courrier', NULL, 'souleye@coud.sn', '126456/L', '338675656'),
(61, 'DIAGNE', 'MADIAGNE', 'madiagne', 1, '$2y$12$75KIKvsQ4Iy1WMavVYgBKOVNqWRS1S5m/N/cWHfmGSr59Ij2AjPxm', 'superadmin', NULL, 'madiagne@coud.sn', '987908/B', '778988787'),
(77, 'NDIAYE', 'Abdou Aziz', 'aaziz', 1, '$2y$12$URjBsWS6mO41MQsS487zDOxnmg4eb3MGrqhy1xUTwG0ePS3mPcela', 'assistant_courrier', NULL, 'aaziz@coud.sn', '123456/H', '789808080'),
(78, 'NDIAYE', 'Aissatou', 'csa', 1, '$2y$12$2SbkJo60P40IqT/aEV3P.Oa32WpmxGSb0/E7YyfBP38UYt7z6PlT.', 'secretariat_csa', NULL, 'aissatou@coud.sn', '123456/J', '789990088');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `archive`
--
ALTER TABLE `archive`
  ADD PRIMARY KEY (`id_archive`),
  ADD UNIQUE KEY `num_correspondance` (`num_correspondance`);

--
-- Index pour la table `courrier`
--
ALTER TABLE `courrier`
  ADD PRIMARY KEY (`id_courrier`),
  ADD UNIQUE KEY `unique_numero` (`Numero_Courrier`),
  ADD KEY `idx_date` (`date`),
  ADD KEY `idx_nature` (`Nature`),
  ADD KEY `idx_type` (`Type`);

--
-- Index pour la table `courriercsa`
--
ALTER TABLE `courriercsa`
  ADD PRIMARY KEY (`id_courriercsa`),
  ADD UNIQUE KEY `unique_numero` (`Numero_Courrier`),
  ADD KEY `idx_date` (`date`),
  ADD KEY `idx_nature` (`Nature`),
  ADD KEY `idx_type` (`Type`);

--
-- Index pour la table `departement`
--
ALTER TABLE `departement`
  ADD PRIMARY KEY (`id_departement`);

--
-- Index pour la table `facture`
--
ALTER TABLE `facture`
  ADD PRIMARY KEY (`id_facture`),
  ADD UNIQUE KEY `numero_courrier` (`numero_courrier`),
  ADD UNIQUE KEY `numero_facture` (`numero_facture`),
  ADD UNIQUE KEY `uk_numero_facture` (`numero_facture`),
  ADD UNIQUE KEY `uk_numero_courrier` (`numero_courrier`);

--
-- Index pour la table `imputation`
--
ALTER TABLE `imputation`
  ADD PRIMARY KEY (`id_imputation`),
  ADD UNIQUE KEY `id_imputation` (`id_imputation`),
  ADD KEY `id_courrier` (`id_courrier`);

--
-- Index pour la table `suivi`
--
ALTER TABLE `suivi`
  ADD PRIMARY KEY (`id_suivi`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_imputation` (`id_imputation`);

--
-- Index pour la table `suivi_courrier`
--
ALTER TABLE `suivi_courrier`
  ADD PRIMARY KEY (`id_suivi`),
  ADD KEY `idx_id_courrier` (`id_courrier`);

--
-- Index pour la table `suivi_courriercsa`
--
ALTER TABLE `suivi_courriercsa`
  ADD PRIMARY KEY (`id_suivi`),
  ADD KEY `idx_id_courrier` (`id_courriercsa`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `Matricule` (`Matricule`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=177;

--
-- AUTO_INCREMENT pour la table `archive`
--
ALTER TABLE `archive`
  MODIFY `id_archive` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `courrier`
--
ALTER TABLE `courrier`
  MODIFY `id_courrier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT pour la table `courriercsa`
--
ALTER TABLE `courriercsa`
  MODIFY `id_courriercsa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `departement`
--
ALTER TABLE `departement`
  MODIFY `id_departement` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `facture`
--
ALTER TABLE `facture`
  MODIFY `id_facture` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT pour la table `imputation`
--
ALTER TABLE `imputation`
  MODIFY `id_imputation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=199;

--
-- AUTO_INCREMENT pour la table `suivi`
--
ALTER TABLE `suivi`
  MODIFY `id_suivi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT pour la table `suivi_courrier`
--
ALTER TABLE `suivi_courrier`
  MODIFY `id_suivi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `suivi_courriercsa`
--
ALTER TABLE `suivi_courriercsa`
  MODIFY `id_suivi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `suivi_courrier`
--
ALTER TABLE `suivi_courrier`
  ADD CONSTRAINT `fk_suivi_courrier` FOREIGN KEY (`id_courrier`) REFERENCES `courrier` (`id_courrier`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `suivi_courriercsa`
--
ALTER TABLE `suivi_courriercsa`
  ADD CONSTRAINT `fk_suivi_courriercsa` FOREIGN KEY (`id_courriercsa`) REFERENCES `courriercsa` (`id_courriercsa`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
