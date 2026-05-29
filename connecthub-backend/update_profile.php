<?php
// Fichier : connecthub-backend/update_profile.php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

if (isset($data->id_user) && isset($data->pseudo) && isset($data->universite) && isset($data->bio)) {
    try {
        $query = "UPDATE Utilisateur SET pseudo = :pseudo, universite = :universite, bio = :bio WHERE id_user = :id_user";
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            'pseudo' => htmlspecialchars(strip_tags($data->pseudo)),
            'universite' => htmlspecialchars(strip_tags($data->universite)),
            'bio' => htmlspecialchars(strip_tags($data->bio)),
            'id_user' => $data->id_user
        ]);

        if ($result) {
            echo json_encode(["success" => true, "message" => "Profil mis à jour avec succès !"]);
        } else {
            echo json_encode(["success" => false, "message" => "Impossible de modifier le profil."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur de base de données : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données incomplètes."]);
}
?>
