<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user) && !empty($data->id_contact)) {
    try {
        // On supprime TOUS les messages entre ces deux utilisateurs
        $query = "DELETE FROM Message 
                  WHERE (id_expediteur = :id_user AND id_destinataire = :id_contact)
                     OR (id_expediteur = :id_contact AND id_destinataire = :id_user)";
                  
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            'id_user' => $data->id_user,
            'id_contact' => $data->id_contact
        ]);

        if($result) {
            echo json_encode(["success" => true, "message" => "Conversation supprimée !"]);
        } else {
            echo json_encode(["success" => false, "message" => "Erreur de suppression."]);
        }
    } catch(PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur SQL : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données incomplètes."]);
}
?>