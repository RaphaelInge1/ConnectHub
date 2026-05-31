-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3307
-- Généré le : dim. 31 mai 2026 à 08:58
-- Version du serveur : 11.4.9-MariaDB
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `connecthub`
--

-- --------------------------------------------------------

--
-- Structure de la table `abonnement_fil`
--

DROP TABLE IF EXISTS `abonnement_fil`;
CREATE TABLE IF NOT EXISTS `abonnement_fil` (
  `id_user` int(11) NOT NULL,
  `id_fil` int(11) NOT NULL,
  PRIMARY KEY (`id_user`,`id_fil`),
  KEY `id_fil` (`id_fil`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `abonnement_hashtag`
--

DROP TABLE IF EXISTS `abonnement_hashtag`;
CREATE TABLE IF NOT EXISTS `abonnement_hashtag` (
  `id_user` int(11) NOT NULL,
  `hashtag` varchar(100) NOT NULL,
  `date_abonnement` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_user`,`hashtag`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `abonnement_hashtag`
--

INSERT INTO `abonnement_hashtag` (`id_user`, `hashtag`, `date_abonnement`) VALUES
(3, 'maths', '2026-05-30 18:01:33');

-- --------------------------------------------------------

--
-- Structure de la table `abonnement_user`
--

DROP TABLE IF EXISTS `abonnement_user`;
CREATE TABLE IF NOT EXISTS `abonnement_user` (
  `id_suiveur` int(11) NOT NULL,
  `id_suivi` int(11) NOT NULL,
  `date_abonnement` timestamp NULL DEFAULT current_timestamp(),
  `statut` varchar(20) NOT NULL DEFAULT 'valide',
  PRIMARY KEY (`id_suiveur`,`id_suivi`),
  KEY `id_suivi` (`id_suivi`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `abonnement_user`
--

INSERT INTO `abonnement_user` (`id_suiveur`, `id_suivi`, `date_abonnement`, `statut`) VALUES
(1, 3, '2026-05-29 20:11:06', 'valide'),
(3, 1, '2026-05-29 20:11:14', 'valide');

-- --------------------------------------------------------

--
-- Structure de la table `demande_certification`
--

DROP TABLE IF EXISTS `demande_certification`;
CREATE TABLE IF NOT EXISTS `demande_certification` (
  `id_demande` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `type_certif` varchar(20) NOT NULL,
  `document_url` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `statut` varchar(20) DEFAULT 'attente',
  `date_demande` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_demande`),
  KEY `id_user` (`id_user`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `demande_certification`
--

INSERT INTO `demande_certification` (`id_demande`, `id_user`, `type_certif`, `document_url`, `message`, `statut`, `date_demande`) VALUES
(3, 3, 'expert', '../../uploads_diplomes/25956abd027ddb9e7140a70cfe7c12ec_diplome.jpeg', '', 'acceptee', '2026-05-29 21:53:46'),
(4, 3, 'expert', '../../uploads_diplomes/73a233ba7948a65c50d0239d21fef8fe_diplome.png', '', 'acceptee', '2026-05-30 09:08:01');

-- --------------------------------------------------------

--
-- Structure de la table `dossier_enregistrement`
--

DROP TABLE IF EXISTS `dossier_enregistrement`;
CREATE TABLE IF NOT EXISTS `dossier_enregistrement` (
  `id_dossier` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `nom_dossier` varchar(100) NOT NULL,
  `date_creation` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_dossier`),
  KEY `id_user` (`id_user`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `dossier_enregistrement`
--

INSERT INTO `dossier_enregistrement` (`id_dossier`, `id_user`, `nom_dossier`, `date_creation`) VALUES
(2, 3, 'etet', '2026-05-30 17:26:19');

-- --------------------------------------------------------

--
-- Structure de la table `enregistrement`
--

DROP TABLE IF EXISTS `enregistrement`;
CREATE TABLE IF NOT EXISTS `enregistrement` (
  `id_enregistrement` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `id_post` int(11) NOT NULL,
  `date_enregistrement` timestamp NULL DEFAULT current_timestamp(),
  `id_dossier` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_enregistrement`),
  UNIQUE KEY `unique_enregistrement` (`id_user`,`id_post`),
  KEY `id_post` (`id_post`),
  KEY `fk_dossier` (`id_dossier`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `enregistrement`
--

INSERT INTO `enregistrement` (`id_enregistrement`, `id_user`, `id_post`, `date_enregistrement`, `id_dossier`) VALUES
(17, 1, 4, '2026-05-29 19:44:46', NULL),
(16, 2, 1, '2026-05-29 14:09:58', NULL),
(18, 1, 5, '2026-05-29 20:12:22', NULL),
(28, 3, 6, '2026-05-30 17:29:58', NULL),
(22, 3, 7, '2026-05-30 17:01:57', NULL),
(29, 1, 10, '2026-05-30 17:33:35', NULL),
(30, 1, 12, '2026-05-30 17:33:42', NULL),
(31, 1, 11, '2026-05-30 17:33:45', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `fil_discussion`
--

DROP TABLE IF EXISTS `fil_discussion`;
CREATE TABLE IF NOT EXISTS `fil_discussion` (
  `id_fil` int(11) NOT NULL AUTO_INCREMENT,
  `nom_tag` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `date_creation` timestamp NULL DEFAULT current_timestamp(),
  `id_createur` int(11) NOT NULL,
  PRIMARY KEY (`id_fil`),
  UNIQUE KEY `nom_tag` (`nom_tag`),
  KEY `id_createur` (`id_createur`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `groupe_discussion`
--

DROP TABLE IF EXISTS `groupe_discussion`;
CREATE TABLE IF NOT EXISTS `groupe_discussion` (
  `id_groupe` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `id_createur` int(11) NOT NULL,
  `date_creation` timestamp NULL DEFAULT current_timestamp(),
  `description` text DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_groupe`),
  KEY `id_createur` (`id_createur`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `interaction`
--

DROP TABLE IF EXISTS `interaction`;
CREATE TABLE IF NOT EXISTS `interaction` (
  `id_interaction` int(11) NOT NULL AUTO_INCREMENT,
  `id_post` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `type_interaction` varchar(20) NOT NULL,
  `contenu` text DEFAULT NULL,
  `date_interaction` timestamp NULL DEFAULT current_timestamp(),
  `lu` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id_interaction`),
  KEY `id_post` (`id_post`),
  KEY `id_user` (`id_user`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `interaction`
--

INSERT INTO `interaction` (`id_interaction`, `id_post`, `id_user`, `type_interaction`, `contenu`, `date_interaction`, `lu`) VALUES
(8, 4, 1, 'like', NULL, '2026-05-29 19:45:53', 0),
(6, 4, 1, 'commentaire', 'Trop bien !', '2026-05-29 19:44:43', 0),
(9, 5, 1, 'like', NULL, '2026-05-29 20:12:04', 1),
(10, 5, 1, 'commentaire', 'Bien joué', '2026-05-29 20:12:26', 1),
(13, 9, 1, 'like', NULL, '2026-05-29 21:32:12', 1),
(14, 7, 3, 'like', NULL, '2026-05-29 22:11:19', 1),
(15, 6, 3, 'like', NULL, '2026-05-29 22:11:19', 1);

-- --------------------------------------------------------

--
-- Structure de la table `invitation_groupe`
--

DROP TABLE IF EXISTS `invitation_groupe`;
CREATE TABLE IF NOT EXISTS `invitation_groupe` (
  `id_invitation` int(11) NOT NULL AUTO_INCREMENT,
  `id_groupe` int(11) NOT NULL,
  `id_expediteur` int(11) NOT NULL,
  `id_destinataire` int(11) NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'En attente',
  `date_invitation` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_invitation`),
  KEY `id_groupe` (`id_groupe`),
  KEY `id_expediteur` (`id_expediteur`),
  KEY `id_destinataire` (`id_destinataire`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `media_publication`
--

DROP TABLE IF EXISTS `media_publication`;
CREATE TABLE IF NOT EXISTS `media_publication` (
  `id_media` int(11) NOT NULL AUTO_INCREMENT,
  `id_post` int(11) NOT NULL,
  `url_fichier` varchar(255) NOT NULL,
  `nom_fichier` varchar(255) NOT NULL,
  `type_media` varchar(20) NOT NULL,
  PRIMARY KEY (`id_media`),
  KEY `id_post` (`id_post`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `media_publication`
--

INSERT INTO `media_publication` (`id_media`, `id_post`, `url_fichier`, `nom_fichier`, `type_media`) VALUES
(1, 10, 'uploads/004078236570b80242330ed14b076c00.jpeg', 'dohyo.jpeg', 'image'),
(2, 10, 'uploads/17c258c4f712df0e5ea916477fbcbd52.jpeg', 'logo_fablab_ben.jpeg', 'image'),
(3, 10, 'uploads/43eece76234c9b47caede71ced2e86a7.jpeg', 'MCHP_Logo_Vertical_4C.jpeg', 'image'),
(4, 10, 'uploads/82d99b9640d596002d0785669e19fcd9.jpeg', 'modelisation.jpeg', 'image'),
(5, 10, 'uploads/ea7e6d5370caa025729cdba46f578c95.png', 'sumo_seul - Copie.png', 'image'),
(6, 10, 'uploads/9703e80b516cf9f754691233f1f57aa5.pdf', 'attestation_de_paiement_administratif-et-financier_boulange.pdf', 'document'),
(7, 10, 'uploads/4750b6889b49b185476d916ec0184b8d.docx', 'attestation_de_paiement_administratif-et-financier_pizza.docx', 'document'),
(8, 11, '../uploads/bdbce2a929034a13d7677fb739854c39.jpeg', 'modelisation.jpeg', 'image'),
(9, 11, '../uploads/6af7bbd1a2786973c87e570e4e648959.png', 'sumo_seul - Copie.png', 'image'),
(10, 11, '../uploads/034fce9fb5530d2b83a1d27e819c58ec.jpeg', 'sumo_seul.jpeg', 'image'),
(11, 11, '../uploads/ae7ae12813a891b179a8efee5dc008a3.png', 'sumo_seul.png', 'image'),
(12, 11, '../uploads/33a3b9fb655954f7e15dbeb65a590482.pdf', 'attestation_de_paiement_administratif-et-financier_boulange.pdf', 'document'),
(13, 12, '../uploads/fdf99b79646f1d70cad739c0c781ebbe.jpeg', 'sumo_seul.jpeg', 'image');

-- --------------------------------------------------------

--
-- Structure de la table `membre_groupe`
--

DROP TABLE IF EXISTS `membre_groupe`;
CREATE TABLE IF NOT EXISTS `membre_groupe` (
  `id_groupe` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `role_groupe` varchar(20) NOT NULL DEFAULT 'membre',
  `date_rejoint` timestamp NULL DEFAULT current_timestamp(),
  `mute_until` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_groupe`,`id_user`),
  KEY `id_user` (`id_user`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `membre_groupe`
--

INSERT INTO `membre_groupe` (`id_groupe`, `id_user`, `role_groupe`, `date_rejoint`, `mute_until`) VALUES
(2, 2, 'admin', '2026-05-29 10:58:59', NULL),
(3, 2, 'admin', '2026-05-29 11:00:34', NULL),
(4, 1, 'admin', '2026-05-29 11:01:19', NULL),
(5, 2, 'admin', '2026-05-29 11:04:13', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `message`
--

DROP TABLE IF EXISTS `message`;
CREATE TABLE IF NOT EXISTS `message` (
  `id_message` int(11) NOT NULL AUTO_INCREMENT,
  `contenu` text NOT NULL,
  `date_envoi` timestamp NULL DEFAULT current_timestamp(),
  `id_expediteur` int(11) NOT NULL,
  `id_destinataire` int(11) DEFAULT NULL,
  `est_lu` tinyint(1) NOT NULL DEFAULT 0,
  `id_groupe` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_message`),
  KEY `id_expediteur` (`id_expediteur`),
  KEY `id_groupe` (`id_groupe`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

DROP TABLE IF EXISTS `paiement`;
CREATE TABLE IF NOT EXISTS `paiement` (
  `id_paiement` int(11) NOT NULL AUTO_INCREMENT,
  `montant` decimal(5,2) NOT NULL,
  `date_transaction` timestamp NULL DEFAULT current_timestamp(),
  `methode_paiement` varchar(50) NOT NULL,
  `id_user` int(11) NOT NULL,
  PRIMARY KEY (`id_paiement`),
  KEY `id_user` (`id_user`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `publication`
--

DROP TABLE IF EXISTS `publication`;
CREATE TABLE IF NOT EXISTS `publication` (
  `id_post` int(11) NOT NULL AUTO_INCREMENT,
  `contenu` text NOT NULL,
  `type_media` varchar(50) DEFAULT NULL,
  `url_fichier` varchar(255) DEFAULT NULL,
  `date_publication` timestamp NULL DEFAULT current_timestamp(),
  `id_user` int(11) NOT NULL,
  `id_fil` int(11) DEFAULT NULL,
  `likes_actifs` tinyint(1) NOT NULL DEFAULT 1,
  `coms_actifs` tinyint(1) NOT NULL DEFAULT 1,
  `est_public` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_post`),
  KEY `id_user` (`id_user`),
  KEY `id_fil` (`id_fil`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `publication`
--

INSERT INTO `publication` (`id_post`, `contenu`, `type_media`, `url_fichier`, `date_publication`, `id_user`, `id_fil`) VALUES
(4, 'teste', NULL, NULL, '2026-05-29 16:57:45', 2, NULL),
(6, 'Teste\r\n\r\n#maths', NULL, NULL, '2026-05-29 20:17:34', 1, NULL),
(7, 'Pk pas \r\n\r\n#maths', NULL, NULL, '2026-05-29 20:17:56', 1, NULL),
(9, 'cc', 'photo', 'uploads/2d79887739783caa0e829418e0ed1ce6.jpg', '2026-05-29 21:04:12', 3, NULL),
(11, ' cc', NULL, NULL, '2026-05-30 13:45:57', 3, NULL),
(12, 'dg', NULL, NULL, '2026-05-30 13:53:40', 3, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `signalement`
--

DROP TABLE IF EXISTS `signalement`;
CREATE TABLE IF NOT EXISTS `signalement` (
  `id_signalement` int(11) NOT NULL AUTO_INCREMENT,
  `id_post` int(11) NOT NULL,
  `id_signaleur` int(11) NOT NULL,
  `motif` varchar(255) NOT NULL,
  `date_signalement` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_signalement`),
  KEY `id_post` (`id_post`),
  KEY `id_signaleur` (`id_signaleur`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `signalement`
--

INSERT INTO `signalement` (`id_signalement`, `id_post`, `id_signaleur`, `motif`, `date_signalement`) VALUES
(1, 4, 1, 'spam', '2026-05-29 20:09:46');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `pseudo` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `universite` varchar(100) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'lambda',
  `est_premium` tinyint(1) NOT NULL DEFAULT 0,
  `date_inscription` timestamp NULL DEFAULT current_timestamp(),
  `est_prive` tinyint(1) NOT NULL DEFAULT 0,
  `bio` text DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `grade_certification` varchar(20) DEFAULT NULL,
  `banni_jusqu_a` datetime DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `pseudo` (`pseudo`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_user`, `pseudo`, `email`, `mot_de_passe`, `universite`, `role`, `est_premium`, `date_inscription`, `est_prive`, `bio`, `profile_picture`, `grade_certification`, `banni_jusqu_a`) VALUES
(1, 'Admin', 'admin@test.com', 'admin', 'Université de Paris', 'admin', 1, '2026-05-28 14:19:16', 1, NULL, NULL, NULL, NULL),
(3, 'raf', 'raf@test.com', 'admin', 'None', 'lambda', 0, '2026-05-29 20:10:34', 1, NULL, NULL, NULL, NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
