<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_bloqueur) && !empty($data->action)) {
    try {
        if ($data->action === 'bloquer' && !empty($data->id_bloque)) {
            // On l'ajoute aux bloqués
            $stmt = $pdo->prepare("INSERT IGNORE INTO Utilisateur_Bloque (id_bloqueur, id_bloque) VALUES (?, ?)");
            $stmt->execute([$data->id_bloqueur, $data->id_bloque]);
            
            // On supprime automatiquement les abonnements entre les deux personnes
            $pdo->prepare("DELETE FROM Abonnement_User WHERE (id_suiveur = ? AND id_suivi = ?) OR (id_suiveur = ? AND id_suivi = ?)")
                ->execute([$data->id_bloqueur, $data->id_bloque, $data->id_bloque, $data->id_bloqueur]);
                
            echo json_encode(["success" => true]);
            
        } elseif ($data->action === 'debloquer' && !empty($data->id_bloque)) {
            $stmt = $pdo->prepare("DELETE FROM Utilisateur_Bloque WHERE id_bloqueur = ? AND id_bloque = ?");
            $stmt->execute([$data->id_bloqueur, $data->id_bloque]);
            echo json_encode(["success" => true]);
            
        } elseif ($data->action === 'lister') {
            $stmt = $pdo->prepare("SELECT u.id_user, u.pseudo, u.profile_picture FROM Utilisateur_Bloque b JOIN Utilisateur u ON b.id_bloque = u.id_user WHERE b.id_bloqueur = ?");
            $stmt->execute([$data->id_bloqueur]);
            echo json_encode(["success" => true, "bloques" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        }
    } catch(PDOException $e) { echo json_encode(["success" => false]); }
}
?>