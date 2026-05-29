<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

$id_user = $_GET['id_user'] ?? null;

if ($id_user) {
    try {
        $query = "SELECT p.*, u.pseudo 
                  FROM Publication p
                  JOIN Enregistrement e ON p.id_post = e.id_post
                  JOIN Utilisateur u ON p.id_user = u.id_user
                  WHERE e.id_user = :id_user
                  ORDER BY e.date_enregistrement DESC";

        $stmt = $pdo->prepare($query);
        $stmt->execute(['id_user' => $id_user]);

        echo json_encode([
            "success" => true,
            "posts" => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            "success" => false,
            "message" => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "message" => "id_user manquant"
    ]);
}
?>