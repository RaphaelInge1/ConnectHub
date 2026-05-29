<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user)) {
    try {
        $query = "SELECT DISTINCT 
                    CASE WHEN id_expediteur = :id_user THEN id_destinataire ELSE id_expediteur END AS id_contact,
                    u.pseudo AS nom
                  FROM Message m
                  JOIN Utilisateur u ON u.id_user = (CASE WHEN m.id_expediteur = :id_user THEN m.id_destinataire ELSE m.id_expediteur END)
                  WHERE m.id_expediteur = :id_user OR m.id_destinataire = :id_user";
                  
        $stmt = $pdo->prepare($query);
        $stmt->execute(['id_user' => $data->id_user]);
        $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $listeConversations = [];
        foreach($contacts as $c) {
            // Cherche le dernier message
            $queryMsg = "SELECT contenu, date_envoi FROM Message 
                         WHERE (id_expediteur = :id_user AND id_destinataire = :id_contact)
                            OR (id_expediteur = :id_contact AND id_destinataire = :id_user)
                         ORDER BY date_envoi DESC LIMIT 1";
            $stmtMsg = $pdo->prepare($queryMsg);
            $stmtMsg->execute(['id_user' => $data->id_user, 'id_contact' => $c['id_contact']]);
            $lastMsg = $stmtMsg->fetch(PDO::FETCH_ASSOC);

            // Compte les messages non lus
            $queryUnread = "SELECT COUNT(id_message) as non_lu FROM Message WHERE id_destinataire = :id_user AND id_expediteur = :id_contact AND est_lu = 0";
            $stmtUnread = $pdo->prepare($queryUnread);
            $stmtUnread->execute(['id_user' => $data->id_user, 'id_contact' => $c['id_contact']]);
            $unread = $stmtUnread->fetch(PDO::FETCH_ASSOC);

            $listeConversations[] = [
                "id" => $c['id_contact'],
                "nom" => $c['nom'],
                "dernierMessage" => $lastMsg ? $lastMsg['contenu'] : "Aucun message",
                "heure" => $lastMsg ? date('H:i', strtotime($lastMsg['date_envoi'])) : "",
                "nonLu" => (int)$unread['non_lu'],
                "type" => "prive"
            ];
        }
        echo json_encode(["success" => true, "conversations" => $listeConversations]);
    } catch(PDOException $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Utilisateur non connecté."]);
}
?>