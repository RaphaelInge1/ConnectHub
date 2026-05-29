<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user) && !empty($data->id_contact)) {
    try {
        // MAGIE : On passe tous les messages de ce contact en "Lu" (1)
        $queryUpdate = "UPDATE Message SET est_lu = 1 WHERE id_destinataire = :id_user AND id_expediteur = :id_contact";
        $stmtUpdate = $pdo->prepare($queryUpdate);
        $stmtUpdate->execute(['id_user' => $data->id_user, 'id_contact' => $data->id_contact]);
        
        $query = "SELECT id_message, contenu, date_envoi, id_expediteur, id_destinataire 
                  FROM Message 
                  WHERE (id_expediteur = :id_user AND id_destinataire = :id_contact)
                     OR (id_expediteur = :id_contact AND id_destinataire = :id_user)
                  ORDER BY date_envoi ASC"; // ASC = du plus ancien au plus récent
                  
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            'id_user' => $data->id_user,
            'id_contact' => $data->id_contact
        ]);
        
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(["success" => true, "messages" => $messages]);
    } catch(PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur SQL : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes."]);
}
?>