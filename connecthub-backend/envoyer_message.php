<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_expediteur) && !empty($data->id_destinataire) && !empty($data->contenu)) {
    try {
        $query = "INSERT INTO Message (contenu, id_expediteur, id_destinataire, date_envoi) 
                  VALUES (:contenu, :id_expediteur, :id_destinataire, NOW())";
                  
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            'contenu' => $data->contenu,
            'id_expediteur' => $data->id_expediteur,
            'id_destinataire' => $data->id_destinataire
        ]);

        if($result) {
            echo json_encode(["success" => true, "message" => "Message envoyé avec succès."]);
        } else {
            echo json_encode(["success" => false, "message" => "Impossible d'enregistrer le message."]);
        }
    } catch(PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur SQL : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données incomplètes."]);
}
?>