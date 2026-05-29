<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$id_user = $_GET['id_user'] ?? 0;
if($id_user) {
    try {
        $stmt = $pdo->prepare("SELECT id_post FROM Interaction WHERE id_user = ? AND type_interaction = 'like'");
        $stmt->execute([$id_user]);
        echo json_encode(["success" => true, "likes" => $stmt->fetchAll(PDO::FETCH_COLUMN)]);
    } catch(PDOException $e) { echo json_encode(["success" => false]); }
}
?>