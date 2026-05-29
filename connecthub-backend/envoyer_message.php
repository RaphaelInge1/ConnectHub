<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_expediteur) && !empty($data->contenu)) {
    try {
        $id_dest = !empty($data->id_destinataire) ? $data->id_destinataire : null;
        $id_grp = !empty($data->id_groupe) ? $data->id_groupe : null;

        // Vérification des restrictions dans le cas d'un groupe
        if($id_grp) {
            $stmtMute = $pdo->prepare("SELECT mute_until FROM Membre_Groupe WHERE id_groupe = :g AND id_user = :u");
            $stmtMute->execute(['g' => $id_grp, 'u' => $data->id_expediteur]);
            $membre = $stmtMute->fetch(PDO::FETCH_ASSOC);

            if($membre && $membre['mute_until'] !== null && strtotime($membre['mute_until']) > time()) {
                echo json_encode(["success" => false, "message" => "Action bloquée. Vous êtes sous restriction jusqu'au " . $membre['mute_until']]);
                exit;
            }
        }

        $query = "INSERT INTO Message (contenu, id_expediteur, id_destinataire, id_groupe, date_envoi) VALUES (:contenu, :id_exp, :id_dest, :id_grp, NOW())";
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            'contenu' => $data->contenu,
            'id_exp' => $data->id_expediteur,
            'id_dest' => $id_dest,
            'id_grp' => $id_grp
        ]);

        echo json_encode(["success" => $result]);
    } catch(PDOException $e) { 
        echo json_encode(["success" => false]); 
    }
}
?>