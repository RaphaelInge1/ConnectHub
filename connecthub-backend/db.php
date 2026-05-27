<?php
// Fichier : connecthub-backend/db.php

// Configuration des identifiants de WampServer
$host = 'localhost';
$db   = 'connecthub';
$user = 'root';
$pass = ''; // Par défaut, le mot de passe est vide sur WampServer

// Le port par défaut est 3306. Si votre Wamp utilise le 3308 pour MySQL, changez-le ici
$port = '3307'; 
$charset = 'utf8mb4';

// Chaîne de connexion (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset;port=$port";

// Options de configuration du moteur PDO (Sécurité et performance)
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Active l'affichage des erreurs SQL claires
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Récupère les données sous forme de tableaux propres
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Sécurité maximale contre les injections SQL
];

try {
    // Tentative de connexion
    $pdo = new PDO($dsn, $user, $pass, $options);
    
    // Ligne de test : Vous pouvez la désactiver (en mettant // devant) une fois que tout fonctionne
    // echo "Super ! La connexion à la base de données ConnectHub a réussi.";

} catch (\PDOException $e) {
    // Si la connexion échoue, on affiche l'erreur
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}