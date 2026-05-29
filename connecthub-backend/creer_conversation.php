<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user) && !empty($data->pseudo_destinataire) && !empty($data->premier_message)) {
    try {
        // 1. Cherche le destinataire
        $queryDest = "SELECT id_user FROM Utilisateur WHERE pseudo = :pseudo";
        $stmtDest = $pdo->prepare($queryDest);
        $stmtDest->execute(['pseudo' => $data->pseudo_destinataire]);
        $dest = $stmtDest->fetch(PDO::FETCH_ASSOC);

        if(!$dest) {
            echo json_encode(["success" => false, "message" => "Cet utilisateur n'existe pas."]);
            exit;
        }
        $id_destinataire = $dest['id_user'];

        // 2. Vérifie si l'expéditeur est Premium ou limité
        $queryUser = "SELECT est_premium FROM Utilisateur WHERE id_user = :id_user";
        $stmtUser = $pdo->prepare($queryUser);
        $stmtUser->execute(['id_user' => $data->id_user]);
        $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

        if($user['est_premium'] == 0) {
            $queryCount = "SELECT COUNT(DISTINCT id_destinataire) as total FROM Message WHERE id_expediteur = :id_user";
            $stmtCount = $pdo->prepare($queryCount);
            $stmtCount->execute(['id_user' => $data->id_user]);
            $count = $stmtCount->fetch(PDO::FETCH_ASSOC);

            if($count['total'] >= 3) {
                echo json_encode(["success" => false, "message" => "👑 Limite atteinte ! Les comptes gratuits ne peuvent créer que 3 conversations."]);
                exit;
            }
        }

        // 3. Insère le premier message
        $queryInsert = "INSERT INTO Message (contenu, id_expediteur, id_destinataire, date_envoi) VALUES (:contenu, :id_user, :id_dest, NOW())";
        $stmtInsert = $pdo->prepare($queryInsert);
        $result = $stmtInsert->execute([
            'contenu' => $data->premier_message,
            'id_user' => $data->id_user,
            'id_dest' => $id_destinataire
        ]);

        if($result) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "message" => "Erreur lors de la création."]);
        }
    } catch(PDOException $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données incomplètes."]);
}
?>