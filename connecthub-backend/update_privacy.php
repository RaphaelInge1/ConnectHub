<?php
// Fichier : connecthub-backend/update_privacy.php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// On importe la connexion à la base de données
require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

// On vérifie que l'on a bien reçu l'ID de l'utilisateur et son choix de confidentialité
if (isset($data->id_user) && isset($data->est_prive)) {
    try {
        // On transforme le vrai/faux de React en 1 ou 0 pour la base MySQL
        $estPriveValue = $data->est_prive ? 1 : 0;

        $query = "UPDATE Utilisateur SET est_prive = :est_prive WHERE id_user = :id_user";
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            'est_prive' => $estPriveValue,
            'id_user' => $data->id_user
        ]);

        if ($result) {
            echo json_encode(["success" => true, "message" => "Statut de confidentialité mis à jour avec succès !"]);
        } else {
            echo json_encode(["success" => false, "message" => "Impossible de modifier la confidentialité."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur de base de données : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données incomplètes pour la mise à jour."]);
}
?>
