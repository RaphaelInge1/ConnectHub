<?php
header("Access-Control-Allow-Origin: *"); header("Content-Type: application/json; charset=UTF-8"); require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));
if(!empty($data->id_post) && !empty($data->id_signaleur) && !empty($data->motif)) {
    $pdo->prepare("INSERT INTO Signalement (id_post, id_signaleur, motif) VALUES (?, ?, ?)")->execute([$data->id_post, $data->id_signaleur, $data->motif]);
    echo json_encode(["success" => true]);
}
?>