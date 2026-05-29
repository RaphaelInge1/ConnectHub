<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->contenu) && !empty($data->id_user)) {
    try {
        $query = "INSERT INTO Publication (contenu, date_publication, id_user) 
                  VALUES (:contenu, NOW(), :id_user)";
        
        $stmt = $pdo->prepare($query);
        
        $result = $stmt->execute([
            'contenu' => htmlspecialchars(strip_tags($data->contenu)),
            'id_user' => $data->id_user
        ]);

        if ($result) {
            echo json_encode(["success" => true, "message" => "Publication enregistrée !"]);
        } else {
            echo json_encode(["success" => false, "message" => "Erreur lors de l'enregistrement."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur base de données : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Le message ou l'utilisateur est manquant."]);
}
?>