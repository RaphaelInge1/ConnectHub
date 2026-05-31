<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->action) && !empty($data->id_user)) {
    try {
        if ($data->action === 'creer' && !empty($data->nom_dossier)) {
            $stmt = $pdo->prepare("INSERT INTO Dossier_Enregistrement (id_user, nom_dossier) VALUES (?, ?)");
            $stmt->execute([$data->id_user, $data->nom_dossier]);
            echo json_encode(["success" => true, "id_dossier" => $pdo->lastInsertId()]);
            
        } elseif ($data->action === 'supprimer' && !empty($data->id_dossier)) {
            $stmt = $pdo->prepare("DELETE FROM Dossier_Enregistrement WHERE id_dossier = ? AND id_user = ?");
            $stmt->execute([$data->id_dossier, $data->id_user]);
            echo json_encode(["success" => true]);
            
        } elseif ($data->action === 'lister') {
            $stmt = $pdo->prepare("SELECT * FROM Dossier_Enregistrement WHERE id_user = ? ORDER BY date_creation DESC");
            $stmt->execute([$data->id_user]);
            echo json_encode(["success" => true, "dossiers" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        }
    } catch(PDOException $e) { 
        echo json_encode(["success" => false, "message" => "Erreur SQL"]); 
    }
}
?>