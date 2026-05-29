<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_demande) && !empty($data->action) && !empty($data->id_user)) {
    try {
        if ($data->action === 'accepter') {
            // On attribue le grade à l'utilisateur
            $stmtGrade = $pdo->prepare("UPDATE Utilisateur SET grade_certification = ? WHERE id_user = ?");
            $stmtGrade->execute([$data->type_certif, $data->id_user]);
            $nouveauStatut = 'acceptee';
        } else {
            $nouveauStatut = 'refusee';
        }
        
        // On ferme la demande
        $stmt = $pdo->prepare("UPDATE Demande_Certification SET statut = ? WHERE id_demande = ?");
        $stmt->execute([$nouveauStatut, $data->id_demande]);
        
        echo json_encode(["success" => true]);
    } catch(PDOException $e) { echo json_encode(["success" => false]); }
}
?>