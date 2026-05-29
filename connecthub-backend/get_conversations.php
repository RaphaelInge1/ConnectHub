<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user)) {
    try {
        // 1. Récupération des conversations privées
        $query = "SELECT DISTINCT CASE WHEN id_expediteur = :id_user THEN id_destinataire ELSE id_expediteur END AS id_contact, u.pseudo AS nom FROM Message m JOIN Utilisateur u ON u.id_user = (CASE WHEN m.id_expediteur = :id_user THEN m.id_destinataire ELSE m.id_expediteur END) WHERE (m.id_expediteur = :id_user OR m.id_destinataire = :id_user) AND m.id_groupe IS NULL";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['id_user' => $data->id_user]);
        $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $listePrives = [];
        foreach($contacts as $c) {
            $stmtMsg = $pdo->prepare("SELECT contenu, date_envoi FROM Message WHERE ((id_expediteur = :u AND id_destinataire = :c) OR (id_expediteur = :c AND id_destinataire = :u)) AND id_groupe IS NULL ORDER BY date_envoi DESC LIMIT 1");
            $stmtMsg->execute(['u' => $data->id_user, 'c' => $c['id_contact']]);
            $lastMsg = $stmtMsg->fetch(PDO::FETCH_ASSOC);

            $stmtUnread = $pdo->prepare("SELECT COUNT(*) as non_lu FROM Message WHERE id_destinataire = :u AND id_expediteur = :c AND est_lu = 0 AND id_groupe IS NULL");
            $stmtUnread->execute(['u' => $data->id_user, 'c' => $c['id_contact']]);
            $unread = $stmtUnread->fetch(PDO::FETCH_ASSOC);

            $listePrives[] = ["id" => $c['id_contact'], "nom" => $c['nom'], "profile_picture" => null, "dernierMessage" => $lastMsg ? $lastMsg['contenu'] : "", "heure" => $lastMsg ? date('H:i', strtotime($lastMsg['date_envoi'])) : "", "nonLu" => (int)$unread['non_lu'], "type" => "prive"];
        }

        // 2. Récupération des groupes
        $queryGrp = "SELECT g.id_groupe, g.nom, g.profile_picture FROM Groupe_Discussion g JOIN Membre_Groupe mg ON g.id_groupe = mg.id_groupe WHERE mg.id_user = :id_user";
        $stmtGrp = $pdo->prepare($queryGrp);
        $stmtGrp->execute(['id_user' => $data->id_user]);
        $groupesDB = $stmtGrp->fetchAll(PDO::FETCH_ASSOC);

        $listeGroupes = [];
        foreach($groupesDB as $g) {
            $stmtMsgGrp = $pdo->prepare("SELECT contenu, date_envoi FROM Message WHERE id_groupe = :g ORDER BY date_envoi DESC LIMIT 1");
            $stmtMsgGrp->execute(['g' => $g['id_groupe']]);
            $lastMsgGrp = $stmtMsgGrp->fetch(PDO::FETCH_ASSOC);

            $listeGroupes[] = ["id" => $g['id_groupe'], "nom" => $g['nom'], "profile_picture" => $g['profile_picture'], "dernierMessage" => $lastMsgGrp ? $lastMsgGrp['contenu'] : "Aucun message", "heure" => $lastMsgGrp ? date('H:i', strtotime($lastMsgGrp['date_envoi'])) : "", "nonLu" => 0, "type" => "groupe"];
        }

        echo json_encode(["success" => true, "conversations" => $listePrives, "groupes" => $listeGroupes]);
    } catch(PDOException $e) { 
        echo json_encode(["success" => false, "message" => $e->getMessage()]); 
    }
}
?>