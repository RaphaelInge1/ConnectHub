<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_user) && !empty($data->id_post)) {
    try {
        // NOUVEAU : On récupère l'ID du dossier s'il est envoyé, sinon on le met à null (dossier général)
        $id_dossier = !empty($data->id_dossier) ? intval($data->id_dossier) : null;

        // On vérifie si la publication est déjà enregistrée par cet utilisateur
        $stmt = $pdo->prepare("SELECT id_enregistrement FROM Enregistrement WHERE id_user = :u AND id_post = :p");
        $stmt->execute([
            'u' => $data->id_user,
            'p' => $data->id_post
        ]);

        if ($stmt->fetch()) {
            // S'il existe déjà, on le supprime (retrait des favoris)
            $stmtDel = $pdo->prepare("DELETE FROM Enregistrement WHERE id_user = :u AND id_post = :p");
            $stmtDel->execute([
                'u' => $data->id_user,
                'p' => $data->id_post
            ]);

            echo json_encode([
                "success" => true,
                "action" => "supprime"
            ]);
        } else {
            // NOUVEAU : S'il n'existe pas, on l'ajoute en incluant le dossier (id_dossier)
            $stmtAdd = $pdo->prepare("INSERT INTO Enregistrement (id_user, id_post, id_dossier) VALUES (:u, :p, :d)");
            $stmtAdd->execute([
                'u' => $data->id_user,
                'p' => $data->id_post,
                'd' => $id_dossier
            ]);

            echo json_encode([
                "success" => true,
                "action" => "ajoute"
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            "success" => false,
            "message" => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "message" => "Données manquantes"
    ]);
}
?>