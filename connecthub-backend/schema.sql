-- 1. CRÉATION DE LA BASE DE DONNÉES ConnectHub
CREATE DATABASE IF NOT EXISTS `connecthub` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `connecthub`;

-- 2. NETTOYAGE DES ANCIENNES TABLES (Dans l'ordre inverse des dépendances pour éviter les erreurs)
DROP TABLE IF EXISTS Paiement;
DROP TABLE IF EXISTS Abonnement_Fil;
DROP TABLE IF EXISTS Abonnement_User;
DROP TABLE IF EXISTS Signalement;
DROP TABLE IF EXISTS Message;
DROP TABLE IF EXISTS Membre_Groupe;
DROP TABLE IF EXISTS Groupe_Discussion;
DROP TABLE IF EXISTS Interaction;
DROP TABLE IF EXISTS Publication;
DROP TABLE IF EXISTS Fil_Discussion;
DROP TABLE IF EXISTS Utilisateur;

-- 3. CRÉATION DES TABLES (Structure complète et validée)

-- Table Utilisateur (Avec les ajouts de profil et option Premium/Privé)
CREATE TABLE Utilisateur (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    universite VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'lambda',
    est_premium BOOLEAN NOT NULL DEFAULT FALSE,
    bio TEXT DEFAULT NULL,
    profile_picture VARCHAR(255) DEFAULT NULL,
    est_prive BOOLEAN NOT NULL DEFAULT FALSE,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table Fil_Discussion (Les hashtags de révision)
CREATE TABLE Fil_Discussion (
    id_fil INT AUTO_INCREMENT PRIMARY KEY,
    nom_tag VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_createur INT NOT NULL,
    FOREIGN KEY (id_createur) REFERENCES Utilisateur(id_user) ON DELETE CASCADE
);

-- Table Publication (Les cours et documents partagés)
CREATE TABLE Publication (
    id_post INT AUTO_INCREMENT PRIMARY KEY,
    contenu TEXT NOT NULL,
    type_media VARCHAR(50) DEFAULT NULL,
    url_fichier VARCHAR(255) DEFAULT NULL,
    date_publication TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_user INT NOT NULL,
    id_fil INT DEFAULT NULL,
    FOREIGN KEY (id_user) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_fil) REFERENCES Fil_Discussion(id_fil) ON DELETE SET NULL
);

-- Table Interaction (Likes et Commentaires)
CREATE TABLE Interaction (
    id_interaction INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(20) NOT NULL,
    texte TEXT DEFAULT NULL,
    date_interaction TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_user INT NOT NULL,
    id_post INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_post) REFERENCES Publication(id_post) ON DELETE CASCADE
);

-- Table Groupe_Discussion (Espaces communautaires)
CREATE TABLE Groupe_Discussion (
    id_groupe INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    id_createur INT NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_createur) REFERENCES Utilisateur(id_user) ON DELETE CASCADE
);

-- Table Membre_Groupe (Savoir qui est dans quel groupe)
CREATE TABLE Membre_Groupe (
    id_groupe INT NOT NULL,
    id_user INT NOT NULL,
    PRIMARY KEY (id_groupe, id_user),
    FOREIGN KEY (id_groupe) REFERENCES Groupe_Discussion(id_groupe) ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES Utilisateur(id_user) ON DELETE CASCADE
);

-- Table Message (Messagerie privée ET de groupe, avec radar de notification)
CREATE TABLE Message (
    id_message INT AUTO_INCREMENT PRIMARY KEY,
    contenu TEXT NOT NULL,
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_expediteur INT NOT NULL,
    id_destinataire INT NULL, -- NULL si c'est un message envoyé dans un groupe
    id_groupe INT NULL,       -- NULL si c'est un message privé (1 à 1)
    est_lu BOOLEAN NOT NULL DEFAULT 0,
    FOREIGN KEY (id_expediteur) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_destinataire) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_groupe) REFERENCES Groupe_Discussion(id_groupe) ON DELETE CASCADE
);

-- Table Signalement (Outil de modération pour l'admin)
CREATE TABLE Signalement (
    id_signalement INT AUTO_INCREMENT PRIMARY KEY,
    motif VARCHAR(100) NOT NULL,
    statut VARCHAR(25) NOT NULL DEFAULT 'En attente',
    date_signalement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_auteur INT NOT NULL,
    id_post_signale INT NOT NULL,
    FOREIGN KEY (id_auteur) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_post_signale) REFERENCES Publication(id_post) ON DELETE CASCADE
);

-- Table Abonnement_User (Suivre un prof ou un élève / Utilisé pour les comptes privés)
CREATE TABLE Abonnement_User (
    id_suiveur INT NOT NULL,
    id_suivi INT NOT NULL,
    PRIMARY KEY (id_suiveur, id_suivi),
    FOREIGN KEY (id_suiveur) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_suivi) REFERENCES Utilisateur(id_user) ON DELETE CASCADE
);

-- Table Abonnement_Fil (Suivre une matière/hashtag)
CREATE TABLE Abonnement_Fil (
    id_user INT NOT NULL,
    id_fil INT NOT NULL,
    PRIMARY KEY (id_user, id_fil),
    FOREIGN KEY (id_user) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_fil) REFERENCES Fil_Discussion(id_fil) ON DELETE CASCADE
);

-- Table Paiement (Traçabilité de l'offre Premium)
CREATE TABLE Paiement (
    id_paiement INT AUTO_INCREMENT PRIMARY KEY,
    montant DECIMAL(5,2) NOT NULL,
    date_transaction TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    methode_paiement VARCHAR(50) NOT NULL,
    id_user INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES Utilisateur(id_user) ON DELETE CASCADE
);
