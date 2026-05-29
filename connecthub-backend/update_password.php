<?php
// Fichier : connecthub-backend/update_password.php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

if (isset($data->id_user) && isset($data->ancien_mdp) && isset($data->nouveau_mdp)) {
    try {
        // 1. Vérification de l'ancien mot de passe
        $queryCheck = "SELECT mot_de_passe FROM Utilisateur WHERE id_user = :id_user";
        $stmtCheck = $pdo->prepare($queryCheck);
        $stmtCheck->execute(['id_user' => $data->id_user]);
        $user = $stmtCheck->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['mot_de_passe'] === $data->ancien_mdp) {
            // 2. Mise à jour avec le nouveau mot de passe
            $queryUpdate = "UPDATE Utilisateur SET mot_de_passe = :nouveau_mdp WHERE id_user = :id_user";
            $stmtUpdate = $pdo->prepare($queryUpdate);
            $result = $stmtUpdate->execute([
                'nouveau_mdp' => $data->nouveau_mdp,
                'id_user' => $data->id_user
            ]);

            if ($result) {
                echo json_encode(["success" => true, "message" => "Mot de passe modifié avec succès !"]);
            } else {
                echo json_encode(["success" => false, "message" => "Erreur lors de la modification."]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "L'ancien mot de passe est incorrect."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur de base de données : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données incomplètes."]);
}
?>
