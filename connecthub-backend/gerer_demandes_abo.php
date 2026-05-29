<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user) && !empty($data->action) && !empty($data->id_suiveur)) {
    try {
        if ($data->action === 'accepter') {
            $stmt = $pdo->prepare("UPDATE Abonnement_User SET statut = 'valide' WHERE id_suivi = :suivi AND id_suiveur = :suiveur");
            $stmt->execute(['suivi' => $data->id_user, 'suiveur' => $data->id_suiveur]);
        } else if ($data->action === 'refuser') {
            $stmt = $pdo->prepare("DELETE FROM Abonnement_User WHERE id_suivi = :suivi AND id_suiveur = :suiveur");
            $stmt->execute(['suivi' => $data->id_user, 'suiveur' => $data->id_suiveur]);
        }
        echo json_encode(["success" => true]);
    } catch(PDOException $e) { echo json_encode(["success" => false]); }
}
?>