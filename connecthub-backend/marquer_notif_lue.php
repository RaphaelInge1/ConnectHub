<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));
if(!empty($data->id_interaction)) {
    $pdo->prepare("UPDATE Interaction SET lu = 1 WHERE id_interaction = ?")->execute([$data->id_interaction]);
    echo json_encode(["success" => true]);
}
?>