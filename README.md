ConnectHub - Réseau social et plateforme communautaire étudiante

Projet Web Dynamique 2026 - ING2

ConnectHub est une plateforme communautaire moderne développée pour les étudiants. Elle permet le partage de publications (textes, images, documents), la gestion d'abonnements, les interactions (likes, commentaires), ainsi qu'un système complet de modération et de certification des comptes géré par des administrateurs.



1. Prérequis techniques

Pour exécuter ce projet localement, vous devez disposer d'un serveur web local avec PHP et MySQL.Serveur Recommandé : WAMP, XAMPP ou MAMP.
Version PHP : 8.0 ou supérieure (Testé sous PHP 8.3.28).
Base de données : MySQL ou MariaDB (Testé sous MariaDB 11.4.9).
Navigateur : Chrome, Firefox ou Edge (JavaScript activé).

Note : Le projet utilise React 18 via CDN (Babel standalone). Aucune installation de Node.js ou NPM n'est requise.



2. Instructions d'installation

Suivez ces étapes pour déployer le projet sur votre machine :

Étape A : Placement des fichiers
1. Décompressez l'archive ZIP du projet.
2. Placez le dossier racine du projet (nommé `ConnectHub`) dans le répertoire web de votre serveur local :
    Sous WAMP : `C:\wamp64\www\`
    Sous XAMPP : `C:\xampp\htdocs\`
    Sous MAMP : `/Applications/MAMP/htdocs/`

Étape B : Base de données
1. Ouvrez phpMyAdmin (généralement accessible via `http://localhost/phpmyadmin`).
2. Créez une nouvelle base de données nommée `connecthub` (Collation : `utf8mb4_unicode_ci`).
3. Allez dans l'onglet "Importer".
4. Sélectionnez le fichier `connecthub.sql` fourni dans cette archive et cliquez sur "Exécuter".
(Ce script va créer toutes les tables nécessaires et insérer des données de test).

Étape C : Configuration de la connexion (Optionnel)
Le projet est configuré par défaut pour un environnement standard (utilisateur `root`, sans mot de passe).
Si votre configuration locale est différente (ex: MAMP sur Mac avec le mot de passe "root"), veuillez modifier les identifiants dans le fichier :
`connecthub-backend/db_config.php`



3. Architecture du Projet

Le projet respecte une séparation stricte entre le front-end et le back-end :

`/connecthub-frontend/src/` : Contient toutes les vues (HTML/CSS/React). C'est ici que l'utilisateur navigue (ex: `connexion.html`, `home.html`).
`/connecthub-backend/` : Contient tous les scripts PHP (API) qui communiquent avec la base de données.
`/uploads/` : Répertoire généré automatiquement stockant les médias des publications.
`/uploads_diplomes/` : Répertoire stockant les justificatifs de certification.



4. Exécution et Test (Comptes de démonstration)

Pour accéder au site, ouvrez votre navigateur et tapez : 
`http://localhost/ConnectHub/connecthub-frontend/src/connexion.html`

Pour faciliter la correction, voici des comptes pré-enregistrés dans la base de données :

1. Compte Administrateur (Modération, signalements, certifications)
Email : `admin@edu.ece.fr`
Mot de passe : `admin`

2. Compte Étudiant Classique (Compte Premium)
Email : `raphael.goncalves@edu.ece.fr`
Mot de passe : `azerty`

3. Compte Étudiant Privé
Email : `mael.martinez@edu.ece.fr`
Mot de passe : `azerty`



5. Dépendances

React 18 & ReactDOM : Importés via un CDN (unpkg.com) pour la réactivité des interfaces.
Babel Standalone : Importé via CDN pour compiler le JSX directement dans le navigateur.
PHP PDO : Utilisé pour les requêtes préparées et la sécurité contre les injections SQL.
ConnectHub - Réseau social et plateforme communautaire étudiante

Projet Web Dynamique 2026 - ING2

ConnectHub est une plateforme communautaire moderne développée pour les étudiants. Elle permet le partage de publications (textes, images, documents), la gestion d'abonnements, les interactions (likes, commentaires), ainsi qu'un système complet de modération et de certification des comptes géré par des administrateurs.



1. Prérequis techniques

Pour exécuter ce projet localement, vous devez disposer d'un serveur web local avec PHP et MySQL.Serveur Recommandé : WAMP, XAMPP ou MAMP.
Version PHP : 8.0 ou supérieure (Testé sous PHP 8.3.28).
Base de données : MySQL ou MariaDB (Testé sous MariaDB 11.4.9).
Navigateur : Chrome, Firefox ou Edge (JavaScript activé).

Note : Le projet utilise React 18 via CDN (Babel standalone). Aucune installation de Node.js ou NPM n'est requise.



2. Instructions d'installation

Suivez ces étapes pour déployer le projet sur votre machine :

Étape A : Placement des fichiers
1. Décompressez l'archive ZIP du projet.
2. Placez le dossier racine du projet (nommé `ConnectHub`) dans le répertoire web de votre serveur local :
    Sous WAMP : `C:\wamp64\www\`
    Sous XAMPP : `C:\xampp\htdocs\`
    Sous MAMP : `/Applications/MAMP/htdocs/`

Étape B : Base de données
1. Ouvrez phpMyAdmin (généralement accessible via `http://localhost/phpmyadmin`).
2. Créez une nouvelle base de données nommée `connecthub` (Collation : `utf8mb4_unicode_ci`).
3. Allez dans l'onglet "Importer".
4. Sélectionnez le fichier `connecthub.sql` fourni dans cette archive et cliquez sur "Exécuter".
(Ce script va créer toutes les tables nécessaires et insérer des données de test).

Étape C : Configuration de la connexion (Optionnel)
Le projet est configuré par défaut pour un environnement standard (utilisateur `root`, sans mot de passe).
Si votre configuration locale est différente (ex: MAMP sur Mac avec le mot de passe "root"), veuillez modifier les identifiants dans le fichier :
`connecthub-backend/db_config.php`



3. Architecture du Projet

Le projet respecte une séparation stricte entre le front-end et le back-end :

`/connecthub-frontend/src/` : Contient toutes les vues (HTML/CSS/React). C'est ici que l'utilisateur navigue (ex: `connexion.html`, `home.html`).
`/connecthub-backend/` : Contient tous les scripts PHP (API) qui communiquent avec la base de données.
`/uploads/` : Répertoire généré automatiquement stockant les médias des publications.
`/uploads_diplomes/` : Répertoire stockant les justificatifs de certification.



4. Exécution et Test (Comptes de démonstration)

Pour accéder au site, ouvrez votre navigateur et tapez : 
`http://localhost/ConnectHub/connecthub-frontend/src/connexion.html`

Pour faciliter la correction, voici des comptes pré-enregistrés dans la base de données :

1. Compte Administrateur (Modération, signalements, certifications)
Email : `admin@edu.ece.fr`
Mot de passe : `admin`

2. Compte Étudiant Classique (Compte Premium)
Email : `raphael.goncalves@edu.ece.fr`
Mot de passe : `azerty`

3. Compte Étudiant Privé
Email : `mael.martinez@edu.ece.fr`
Mot de passe : `azerty`



5. Dépendances

React 18 & ReactDOM : Importés via un CDN (unpkg.com) pour la réactivité des interfaces.
Babel Standalone : Importé via CDN pour compiler le JSX directement dans le navigateur.
PHP PDO : Utilisé pour les requêtes préparées et la sécurité contre les injections SQL.
