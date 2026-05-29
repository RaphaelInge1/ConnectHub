<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_user) && !empty($data->id_post)) {
    try {
        $stmt = $pdo->prepare("SELECT id_enregistrement FROM Enregistrement WHERE id_user = :u AND id_post = :p");
        $stmt->execute([
            'u' => $data->id_user,
            'p' => $data->id_post
        ]);

        if ($stmt->fetch()) {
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
            $stmtAdd = $pdo->prepare("INSERT INTO Enregistrement (id_user, id_post) VALUES (:u, :p)");
            $stmtAdd->execute([
                'u' => $data->id_user,
                'p' => $data->id_post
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