<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_post) && !empty($data->id_user)) {
    try {
        $stmt = $pdo->prepare("DELETE FROM Publication WHERE id_post = :p AND id_user = :u");
        $stmt->execute(['p' => $data->id_post, 'u' => $data->id_user]);
        echo json_encode(["success" => true]);
    } catch(PDOException $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
}
?>