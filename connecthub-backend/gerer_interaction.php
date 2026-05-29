<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user) && !empty($data->id_post) && !empty($data->action)) {
    try {
        if ($data->action === 'like') {
            // Vérifier si déjà liké
            $stmt = $pdo->prepare("SELECT id_interaction FROM Interaction WHERE id_post = ? AND id_user = ? AND type_interaction = 'like'");
            $stmt->execute([$data->id_post, $data->id_user]);
            if($stmt->fetch()) {
                $pdo->prepare("DELETE FROM Interaction WHERE id_post = ? AND id_user = ? AND type_interaction = 'like'")->execute([$data->id_post, $data->id_user]);
                echo json_encode(["success" => true, "liked" => false]);
            } else {
                $pdo->prepare("INSERT INTO Interaction (id_post, id_user, type_interaction) VALUES (?, ?, 'like')")->execute([$data->id_post, $data->id_user]);
                echo json_encode(["success" => true, "liked" => true]);
            }
        } else if ($data->action === 'commentaire' && !empty($data->contenu)) {
            $pdo->prepare("INSERT INTO Interaction (id_post, id_user, type_interaction, contenu) VALUES (?, ?, 'commentaire', ?)")->execute([$data->id_post, $data->id_user, $data->contenu]);
            echo json_encode(["success" => true]);
        }
    } catch(PDOException $e) { echo json_encode(["success" => false, "message" => $e->getMessage()]); }
}
?>