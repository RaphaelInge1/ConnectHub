<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user)) {
    try {
        $id_user = $data->id_user;
        $notifications = [];

        // Demandes d'abonnement (Toujours considérées comme non lues tant qu'elles sont "en attente")
        $stmtAbo = $pdo->prepare("SELECT au.id_suiveur as id_source, u.pseudo, u.profile_picture, au.date_abonnement as date_notif, 'demande_abo' as type, 0 as id_interaction, 0 as id_post, 0 as lu
                                  FROM Abonnement_User au 
                                  JOIN Utilisateur u ON au.id_suiveur = u.id_user 
                                  WHERE au.id_suivi = :id AND au.statut = 'attente'");
        $stmtAbo->execute(['id' => $id_user]);
        $notifications = array_merge($notifications, $stmtAbo->fetchAll(PDO::FETCH_ASSOC));

        // Likes et Commentaires
        $checkTable = $pdo->query("SHOW TABLES LIKE 'Interaction'");
        if($checkTable->rowCount() > 0) {
            $stmtInt = $pdo->prepare("SELECT i.id_user as id_source, u.pseudo, u.profile_picture, i.date_interaction as date_notif, i.type_interaction as type, i.id_post, i.id_interaction, i.lu 
                                      FROM Interaction i
                                      JOIN Utilisateur u ON i.id_user = u.id_user
                                      JOIN Publication p ON i.id_post = p.id_post
                                      WHERE p.id_user = :id AND i.id_user != :id");
            $stmtInt->execute(['id' => $id_user]);
            $notifications = array_merge($notifications, $stmtInt->fetchAll(PDO::FETCH_ASSOC));
        }

        // Tri chronologique
        usort($notifications, function($a, $b) { return strtotime($b['date_notif']) - strtotime($a['date_notif']); });

        // Calcul du nombre de pastilles rouges (non lus)
        $non_lus = 0;
        foreach($notifications as $n) { if($n['type'] === 'demande_abo' || $n['lu'] == 0) { $non_lus++; } }

        echo json_encode(["success" => true, "notifications" => $notifications, "non_lus" => $non_lus]);
    } catch(PDOException $e) { echo json_encode(["success" => false]); }
}
?>