<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));
if(!empty($data->id_interaction) && !empty($data->id_user)) {
    $pdo->prepare("DELETE FROM Interaction WHERE id_interaction = ? AND id_user = ? AND type_interaction = 'commentaire'")->execute([$data->id_interaction, $data->id_user]);
    echo json_encode(["success" => true]);
}
?>