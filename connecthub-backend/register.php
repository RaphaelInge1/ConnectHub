<?php
// Fichier : connecthub-backend/register.php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// On appelle ton fichier db.php pour utiliser la connexion $pdo
require_once 'db.php';

$data = json_decode(file_get_contents("php://input"));

if (
    !empty($data->pseudo) &&
    !empty($data->email) &&
    !empty($data->mot_de_passe) &&
    !empty($data->universite)
) {
    $pseudo = htmlspecialchars(strip_tags($data->pseudo));
    $email = filter_var($data->email, FILTER_SANITIZE_EMAIL);
    $universite = htmlspecialchars(strip_tags($data->universite));
    
    $mot_de_passe_hash = password_hash($data->mot_de_passe, PASSWORD_BCRYPT);
    $role = 'lambda'; 
    $est_premium = 0; // Faux par défaut

    try {
        $query = "INSERT INTO Utilisateur (pseudo, email, mot_de_passe, universite, role, est_premium) 
                  VALUES (:pseudo, :email, :mot_de_passe, :universite, :role, :est_premium)";
        
        $stmt = $pdo->prepare($query);

        $stmt->bindParam(':pseudo', $pseudo);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':mot_de_passe', $mot_de_passe_hash);
        $stmt->bindParam(':universite', $universite);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':est_premium', $est_premium);

        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(["status" => "success", "message" => "Utilisateur créé avec succès !"]);
        } else {
            http_response_code(503);
            echo json_encode(["status" => "error", "message" => "Impossible de créer l'utilisateur."]);
        }
    } catch (\PDOException $e) {
        if ($e->getCode() == 23000) {
            http_response_code(409);
            echo json_encode(["status" => "error", "message" => "Cet email ou pseudo est déjà utilisé."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Erreur de base de données : " . $e->getMessage()]);
        }
    }
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Données incomplètes. Veuillez remplir tous les champs."]);
}
?>