<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// MAGIE : On importe la connexion depuis notre fichier central !
require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

// On change $data->email par $data->identifiant
if(isset($data->identifiant) && isset($data->password)) {
    
    // On cherche soit dans la colonne email, soit dans la colonne pseudo !
    $query = "SELECT * FROM Utilisateur WHERE email = :identifiant OR pseudo = :identifiant";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['identifiant' => $data->identifiant]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && $user['mot_de_passe'] === $data->password) {
        echo json_encode([
            "success" => true, 
            "role" => $user['role'],
            "id_user" => $user['id_user'],
            "pseudo" => $user['pseudo']
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Identifiant ou mot de passe incorrect."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes."]);
}