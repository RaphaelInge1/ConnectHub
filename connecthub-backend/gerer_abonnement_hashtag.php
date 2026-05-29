<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user) && !empty($data->hashtag)) {
    // Nettoyage : On retire le '#' si l'utilisateur l'a tapé
    $tag = str_replace('#', '', trim($data->hashtag));
    
    try {
        $stmtCheck = $pdo->prepare("SELECT * FROM Abonnement_Hashtag WHERE id_user = :u AND hashtag = :h");
        $stmtCheck->execute(['u' => $data->id_user, 'h' => $tag]);
        
        if($stmtCheck->fetch()) {
            $stmtDel = $pdo->prepare("DELETE FROM Abonnement_Hashtag WHERE id_user = :u AND hashtag = :h");
            $stmtDel->execute(['u' => $data->id_user, 'h' => $tag]);
            echo json_encode(["success" => true, "action" => "desabonne"]);
        } else {
            $stmtAdd = $pdo->prepare("INSERT INTO Abonnement_Hashtag (id_user, hashtag) VALUES (:u, :h)");
            $stmtAdd->execute(['u' => $data->id_user, 'h' => $tag]);
            echo json_encode(["success" => true, "action" => "abonne"]);
        }
    } catch(PDOException $e) { echo json_encode(["success" => false, "message" => $e->getMessage()]); }
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes"]);
}
?>