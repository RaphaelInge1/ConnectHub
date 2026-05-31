-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3307
-- Généré le : dim. 31 mai 2026 à 16:29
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
(8, 9, '2026-05-31 15:32:10', 'valide');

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
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `demande_certification`
--

INSERT INTO `demande_certification` (`id_demande`, `id_user`, `type_certif`, `document_url`, `message`, `statut`, `date_demande`) VALUES
(5, 8, 'passionne', NULL, 'Je souhaites m&#039;investir dans ce reseau', 'attente', '2026-05-31 15:33:19');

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
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `dossier_enregistrement`
--

INSERT INTO `dossier_enregistrement` (`id_dossier`, `id_user`, `nom_dossier`, `date_creation`) VALUES
(3, 8, 'cours', '2026-05-31 15:32:35');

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
) ENGINE=MyISAM AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `enregistrement`
--

INSERT INTO `enregistrement` (`id_enregistrement`, `id_user`, `id_post`, `date_enregistrement`, `id_dossier`) VALUES
(34, 8, 18, '2026-05-31 15:32:35', 3);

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
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `interaction`
--

INSERT INTO `interaction` (`id_interaction`, `id_post`, `id_user`, `type_interaction`, `contenu`, `date_interaction`, `lu`) VALUES
(19, 21, 8, 'like', NULL, '2026-05-31 15:32:17', 0),
(18, 19, 8, 'like', NULL, '2026-05-31 15:32:15', 0),
(17, 21, 8, 'commentaire', 'oui !!!! tu es bon en electromag ? si oui regarde mon dernier post !', '2026-05-31 15:32:07', 0);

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
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `media_publication`
--

INSERT INTO `media_publication` (`id_media`, `id_post`, `url_fichier`, `nom_fichier`, `type_media`) VALUES
(30, 22, 'uploads/06f07db03b98bcdf2c4c3cf824aca0ea.png', 'Capture d’écran 2026-05-31 172754.png', 'image'),
(29, 22, 'uploads/21618094907cc774c78c2f6a82026217.png', 'Capture d’écran 2026-05-31 172818.png', 'image'),
(28, 22, 'uploads/aa95636b632af1b8b150ca6772b982a3.png', 'Capture d’écran 2026-05-31 172835.png', 'image'),
(27, 22, 'uploads/e64a08da71e02ddb379eb9b833b6121a.png', 'Capture d’écran 2026-05-31 172905.png', 'image'),
(26, 22, 'uploads/ecaba3e2e345600e1760544c5eecad46.png', 'Capture d’écran 2026-05-31 172921.png', 'image'),
(25, 22, 'uploads/45523843d084f6fae18b14c8465edbd1.png', 'Capture d’écran 2026-05-31 172934.png', 'image'),
(24, 22, 'uploads/7aa24708977620a81939d2d8da3717ca.png', 'Capture d’écran 2026-05-31 172956.png', 'image'),
(23, 22, 'uploads/e303320b4ecd569171eef38ccc945e02.png', 'Capture d’écran 2026-05-31 173010.png', 'image'),
(22, 22, 'uploads/a13ae95269425a12d32622358a707a7b.png', 'Capture d’écran 2026-05-31 173027.png', 'image'),
(21, 22, 'uploads/51aee11b970a1faebd446eb77f42b6e1.png', 'Capture d’écran 2026-05-31 173048.png', 'image'),
(20, 20, 'uploads/d8e98f9e81783779571550644c714e78.jpg', 'lets-goooooo-e552e4d6ed.jpg', 'image'),
(19, 18, 'uploads/ccd3b7aba730ffeda73d466345df98fd.pdf', 'Chapitre 6 Intégrales de surface 2025-2026.pdf', 'document');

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
-- Structure de la table `notification`
--

DROP TABLE IF EXISTS `notification`;
CREATE TABLE IF NOT EXISTS `notification` (
  `id_notif` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `id_acteur` int(11) NOT NULL,
  `type_notif` varchar(50) NOT NULL,
  `id_post` int(11) DEFAULT NULL,
  `lu` tinyint(1) DEFAULT 0,
  `date_notif` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_notif`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `publication`
--

INSERT INTO `publication` (`id_post`, `contenu`, `type_media`, `url_fichier`, `date_publication`, `id_user`, `id_fil`, `likes_actifs`, `coms_actifs`, `est_public`) VALUES
(21, 'Il y a des gens d&#039;autres écoles qui veulent faire une session révision ?', NULL, NULL, '2026-05-31 13:43:08', 9, NULL, 1, 1, 1),
(20, 'C&#039;est bientot la fin de l&#039;année ', NULL, NULL, '2026-05-31 13:42:26', 9, NULL, 1, 1, 0),
(19, 'Qui viens vendredi a l&#039;amphi de 18h ?', NULL, NULL, '2026-05-31 13:39:53', 6, NULL, 1, 1, 0),
(18, 'Vous en pensez quoi du dernier cours de maths ???\r\n\r\n#Maths', NULL, NULL, '2026-05-31 13:38:57', 6, NULL, 0, 1, 0),
(22, 'Quelqu&#039;un peut m&#039;aider pour ce sujet ?\r\n\r\n#electromag', NULL, NULL, '2026-05-31 15:31:32', 8, NULL, 1, 1, 0);

-- --------------------------------------------------------

--
-- Structure de la table `signalement`
--

DROP TABLE IF EXISTS `signalement`;
CREATE TABLE IF NOT EXISTS `signalement` (
  `id_signalement` int(11) NOT NULL AUTO_INCREMENT,
  `id_post` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `motif` varchar(255) NOT NULL,
  `date_signalement` timestamp NULL DEFAULT current_timestamp(),
  `statut` varchar(50) DEFAULT 'en_attente',
  PRIMARY KEY (`id_signalement`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_user`, `pseudo`, `email`, `mot_de_passe`, `universite`, `role`, `est_premium`, `date_inscription`, `est_prive`, `bio`, `profile_picture`, `grade_certification`, `banni_jusqu_a`) VALUES
(6, 'AntoineR', 'Antoine.rimonteil@edu.ece.fr', 'azerty', 'ece', 'lambda', 0, '2026-05-31 13:24:13', 0, NULL, NULL, NULL, NULL),
(7, 'admin1', 'admin@edu.ece.fr', 'admin', 'ece', 'admin', 0, '2026-05-31 13:24:38', 0, NULL, NULL, NULL, NULL),
(8, 'raph.gc', 'raphael.goncalves@edu.ece.fr', 'azerty', 'ece', 'lambda', 1, '2026-05-31 13:25:25', 0, NULL, NULL, NULL, NULL),
(9, 'mael.m', 'mael.martinez@edu.ece.fr', 'azerty', 'ece', 'lambda', 0, '2026-05-31 13:25:53', 1, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur_bloque`
--

DROP TABLE IF EXISTS `utilisateur_bloque`;
CREATE TABLE IF NOT EXISTS `utilisateur_bloque` (
  `id_bloqueur` int(11) NOT NULL,
  `id_bloque` int(11) NOT NULL,
  `date_blocage` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_bloqueur`,`id_bloque`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
