-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3307
-- Généré le : ven. 29 mai 2026 à 11:49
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
-- Structure de la table `abonnement_user`
--

DROP TABLE IF EXISTS `abonnement_user`;
CREATE TABLE IF NOT EXISTS `abonnement_user` (
  `id_suiveur` int(11) NOT NULL,
  `id_suivi` int(11) NOT NULL,
  PRIMARY KEY (`id_suiveur`,`id_suivi`),
  KEY `id_suivi` (`id_suivi`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `type` varchar(20) NOT NULL,
  `texte` text DEFAULT NULL,
  `date_interaction` timestamp NULL DEFAULT current_timestamp(),
  `id_user` int(11) NOT NULL,
  `id_post` int(11) NOT NULL,
  PRIMARY KEY (`id_interaction`),
  KEY `id_user` (`id_user`),
  KEY `id_post` (`id_post`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  PRIMARY KEY (`id_post`),
  KEY `id_user` (`id_user`),
  KEY `id_fil` (`id_fil`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- rajouter nombre de likes:
-- `likes` int(11) DEFAULT NULL,


-- --------------------------------------------------------

--
-- Structure de la table `signalement`
--

DROP TABLE IF EXISTS `signalement`;
CREATE TABLE IF NOT EXISTS `signalement` (
  `id_signalement` int(11) NOT NULL AUTO_INCREMENT,
  `motif` varchar(100) NOT NULL,
  `statut` varchar(25) NOT NULL DEFAULT 'En attente',
  `date_signalement` timestamp NULL DEFAULT current_timestamp(),
  `id_auteur` int(11) NOT NULL,
  `id_post_signale` int(11) NOT NULL,
  PRIMARY KEY (`id_signalement`),
  KEY `id_auteur` (`id_auteur`),
  KEY `id_post_signale` (`id_post_signale`)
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
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `pseudo` (`pseudo`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE Enregistrement (
    id_enregistrement INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_post INT NOT NULL,
    date_enregistrement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_post) REFERENCES Publication(id_post) ON DELETE CASCADE,
    UNIQUE KEY unique_enregistrement (id_user, id_post) -- Empêche d'enregistrer deux fois le même post
);
--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_user`, `pseudo`, `email`, `mot_de_passe`, `universite`, `role`, `est_premium`, `date_inscription`, `est_prive`, `bio`, `profile_picture`) VALUES
(1, 'Admin', 'admin@test.com', 'admin', 'Université de Paris', 'admin', 1, '2026-05-28 14:19:16', 0, NULL, NULL),
(2, 'RAF', 'RAF@test.com', 'admin', 'None', 'lambda', 0, '2026-05-29 07:14:29', 0, NULL, NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
