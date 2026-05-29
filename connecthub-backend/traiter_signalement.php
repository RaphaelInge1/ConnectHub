<?php
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_signalement) && !empty($data->action)) {
    try {
        if ($data->action === 'ignorer') {
            $pdo->prepare("DELETE FROM Signalement WHERE id_signalement = ?")->execute([$data->id_signalement]);
        } 
        else if ($data->action === 'supprimer_post') {
            $pdo->prepare("DELETE FROM Publication WHERE id_post = ?")->execute([$data->id_post]);
        }
        else if ($data->action === 'bannir_user' && !empty($data->id_auteur)) {
            // On récupère la durée en jours choisie par l'admin (ex: 30 jours, ou 36500 pour permanent)
            $duree = isset($data->duree) ? intval($data->duree) : 365;
            
            $stmt = $pdo->prepare("UPDATE Utilisateur SET banni_jusqu_a = DATE_ADD(NOW(), INTERVAL ? DAY) WHERE id_user = ?");
            $stmt->execute([$duree, $data->id_auteur]);
            
            // On nettoie le signalement traité
            $pdo->prepare("DELETE FROM Signalement WHERE id_signalement = ?")->execute([$data->id_signalement]);
        }
        echo json_encode(["success" => true]);
    } catch(PDOException $e) { echo json_encode(["success" => false]); }
}
?>