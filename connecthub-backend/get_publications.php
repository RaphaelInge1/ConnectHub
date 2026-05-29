<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user)) {
    try {
        if(!empty($data->id_contact)) {
            // HISTORIQUE PRIVÉ
            $pdo->prepare("UPDATE Message SET est_lu = 1 WHERE id_destinataire = :u AND id_expediteur = :c")->execute(['u' => $data->id_user, 'c' => $data->id_contact]);
            $stmt = $pdo->prepare("SELECT id_message, contenu, date_envoi, id_expediteur FROM Message WHERE ((id_expediteur = :u AND id_destinataire = :c) OR (id_expediteur = :c AND id_destinataire = :u)) AND id_groupe IS NULL ORDER BY date_envoi ASC");
            $stmt->execute(['u' => $data->id_user, 'c' => $data->id_contact]);
            echo json_encode(["success" => true, "messages" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        } 
        else if(!empty($data->id_groupe)) {
            // HISTORIQUE GROUPE
            $stmt = $pdo->prepare("SELECT m.id_message, m.contenu, m.date_envoi, m.id_expediteur, u.pseudo AS expediteur_nom FROM Message m JOIN Utilisateur u ON m.id_expediteur = u.id_user WHERE m.id_groupe = :g ORDER BY m.date_envoi ASC");
            $stmt->execute(['g' => $data->id_groupe]);
            echo json_encode(["success" => true, "messages" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        }
    } catch(PDOException $e) { echo json_encode(["success" => false]); }
}
?>