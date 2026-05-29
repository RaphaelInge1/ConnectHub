<?php
// db_config.php : Fichier de configuration de la base de données

$host = '127.0.0.1';
$port = '3307'; // Changer en fonction du port utilisé
$db_name = 'connecthub';
$username = 'root';
$password = ''; 

try {
    $pdo = new PDO("mysql:host=" . $host . ";port=" . $port . ";dbname=" . $db_name . ";charset=utf8", $username, $password);
    // On configure PDO pour qu'il affiche bien les erreurs
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $exception) {
    echo json_encode(["success" => false, "message" => "Erreur de connexion MySQL : " . $exception->getMessage()]);
    exit;
}
?>