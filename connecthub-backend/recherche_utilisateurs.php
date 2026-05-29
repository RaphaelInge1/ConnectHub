<?php
// Fichier : connecthub-backend/recherche_utilisateurs.php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

// On vérifie juste qu'on a bien l'ID de l'utilisateur qui fait la recherche
if(isset($data->id_user)) {
    try {
        // On récupère la recherche, et si elle n'existe pas, on la met vide par défaut
        $recherche = isset($data->recherche) ? trim($data->recherche) : "";

        if ($recherche === "") {
            // SCÉNARIO 1 : La barre est vide -> On donne 7 suggestions
            $query = "SELECT id_user, pseudo, universite, bio, profile_picture 
                      FROM Utilisateur 
                      WHERE id_user != :id_user 
                      ORDER BY pseudo ASC 
                      LIMIT 7";
            $stmt = $pdo->prepare($query);
            $stmt->execute(['id_user' => $data->id_user]);

        } else {
            // SCÉNARIO 2 : L'utilisateur tape un truc -> On cherche la correspondance
            $terme = "%" . $recherche . "%";
            $query = "SELECT id_user, pseudo, universite, bio, profile_picture 
                      FROM Utilisateur 
                      WHERE (pseudo LIKE :terme OR universite LIKE :terme) 
                      AND id_user != :id_user 
                      LIMIT 20";
            $stmt = $pdo->prepare($query);
            $stmt->execute([
                'terme' => $terme,
                'id_user' => $data->id_user
            ]);
        }

        $utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "utilisateurs" => $utilisateurs]);

    } catch(PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur SQL : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données de recherche manquantes."]);
}
?>
