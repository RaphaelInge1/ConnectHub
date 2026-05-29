<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user)) {
    try {
        $nouveauGrade = !empty($data->nouveau_grade) ? $data->nouveau_grade : null;
        $stmt = $pdo->prepare("UPDATE Utilisateur SET grade_certification = ? WHERE id_user = ?");
        $stmt->execute([$nouveauGrade, $data->id_user]);
        echo json_encode(["success" => true]);
    } catch(PDOException $e) { echo json_encode(["success" => false]); }
}
?>