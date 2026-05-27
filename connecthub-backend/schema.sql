-- En cas de réinstallation, on nettoie les anciennes tables dans l'ordre inverse des clés étrangères
DROP TABLE IF EXISTS Abonnement_Fil;
DROP TABLE IF EXISTS Abonnement_User;
DROP TABLE IF EXISTS Signalement;
DROP TABLE IF EXISTS Interaction;
DROP TABLE IF EXISTS Publication;
DROP TABLE IF EXISTS Message;
DROP TABLE IF EXISTS Paiement;
DROP TABLE IF EXISTS Fil_Discussion;
DROP TABLE IF EXISTS Utilisateur;

-- 1. Table Utilisateur (Ajout de est_premium pour le bridage)
CREATE TABLE Utilisateur (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    universite VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'lambda', -- lambda, admin
    est_premium BOOLEAN NOT NULL DEFAULT FALSE,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table Fil_Discussion (Les catégories / hashtags comme #Maths, #Méca)
CREATE TABLE Fil_Discussion (
    id_fil INT AUTO_INCREMENT PRIMARY KEY,
    nom_tag VARCHAR(50) NOT NULL UNIQUE, -- ex: "Maths"
    description TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_createur INT NOT NULL,
    FOREIGN KEY (id_createur) REFERENCES Utilisateur(id_user) ON DELETE CASCADE
);

-- 3. Table Publication (Liée à l'auteur et potentiellement à un fil/hashtag)
CREATE TABLE Publication (
    id_post INT AUTO_INCREMENT PRIMARY KEY,
    contenu TEXT NOT NULL,
    type_media VARCHAR(50) DEFAULT NULL, -- texte, photo, video, document
    url_fichier VARCHAR(255) DEFAULT NULL, -- lien vers le fichier de révision stocké
    date_publication TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_user INT NOT NULL,
    id_fil INT DEFAULT NULL, -- NULL si c'est un post perso sur son profil
    FOREIGN KEY (id_user) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_fil) REFERENCES Fil_Discussion(id_fil) ON DELETE SET NULL
);

-- 4. Table Interaction (Pour centraliser les Likes et les Commentaires)
CREATE TABLE Interaction (
    id_interaction INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(20) NOT NULL, -- 'like' ou 'commentaire'
    texte TEXT DEFAULT NULL,   -- Rempli uniquement si type = 'commentaire'
    date_interaction TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_user INT NOT NULL,
    id_post INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_post) REFERENCES Publication(id_post) ON DELETE CASCADE
);

-- 5. Table Message (Messagerie privée et gestion de groupe)
CREATE TABLE Message (
    id_message INT AUTO_INCREMENT PRIMARY KEY,
    contenu TEXT NOT NULL,
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_expediteur INT NOT NULL,
    id_destinataire INT NOT NULL, -- Peut représenter l'ID d'un user ou d'un groupe selon vos règles métiers
    FOREIGN KEY (id_expediteur) REFERENCES Utilisateur(id_user) ON DELETE CASCADE
);

-- 6. Table Signalement (Outil clé pour le dashboard de modération de l'admin)
CREATE TABLE Signalement (
    id_signalement INT AUTO_INCREMENT PRIMARY KEY,
    motif VARCHAR(100) NOT NULL, -- Spam, Insultes, Hors-sujet, etc.
    statut VARCHAR(25) NOT NULL DEFAULT 'En attente', -- En attente, Traité, Rejeté
    date_signalement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_auteur INT NOT NULL, -- Qui signale
    id_post_signale INT NOT NULL, -- Qu'est-ce qui est signalé
    FOREIGN KEY (id_auteur) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_post_signale) REFERENCES Publication(id_post) ON DELETE CASCADE
);

-- 7. Table Abonnement_User (Système de follow entre étudiants / profs)
CREATE TABLE Abonnement_User (
    id_suiveur INT NOT NULL,
    id_suivi INT NOT NULL,
    PRIMARY KEY (id_suiveur, id_suivi),
    FOREIGN KEY (id_suiveur) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_suivi) REFERENCES Utilisateur(id_user) ON DELETE CASCADE
);

-- 8. Table Abonnement_Fil (Pour suivre un hashtag de cours spécifique)
CREATE TABLE Abonnement_Fil (
    id_user INT NOT NULL,
    id_fil INT NOT NULL,
    PRIMARY KEY (id_user, id_fil),
    FOREIGN KEY (id_user) REFERENCES Utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_fil) REFERENCES Fil_Discussion(id_fil) ON DELETE CASCADE
);

-- 9. Table Paiement (Historique et validation de l'abonnement Premium)
CREATE TABLE Paiement (
    id_paiement INT AUTO_INCREMENT PRIMARY KEY,
    montant DECIMAL(5,2) NOT NULL, -- ex: 4.99
    date_transaction TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    methode_paiement VARCHAR(50) NOT NULL, -- Stripe, PayPal, CB
    id_user INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES Utilisateur(id_user) ON DELETE CASCADE
);