<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

// On vérifie que toutes les données sont bien là
if (!empty($data->id_post) && !empty($data->id_signaleur) && !empty($data->motif)) {
    try {
        // 1. Enregistrement du signalement
        $stmt = $pdo->prepare("INSERT INTO Signalement (id_post, id_user, motif) VALUES (?, ?, ?)");
        $stmt->execute([$data->id_post, $data->id_signaleur, $data->motif]);

        // 2. Notification aux admins
        $stmtAdmins = $pdo->query("SELECT id_user FROM Utilisateur WHERE role = 'admin'");
        $admins = $stmtAdmins->fetchAll(PDO::FETCH_COLUMN);

        if (count($admins) > 0) {
            $insertNotif = $pdo->prepare("INSERT INTO Notification (id_user, id_acteur, type_notif, id_post) VALUES (?, ?, 'signalement', ?)");
            foreach ($admins as $admin_id) {
                // L'admin_id reçoit la notif, l'id_signaleur est l'acteur
                $insertNotif->execute([$admin_id, $data->id_signaleur, $data->id_post]);
            }
        }

        echo json_encode(["success" => true]);
    } catch(PDOException $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes"]);
}
?>