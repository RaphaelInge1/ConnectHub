<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user)) {
    try {
        // On compte les messages adressés à l'utilisateur qui ne sont pas encore lus
        $query = "SELECT COUNT(id_message) as total FROM Message WHERE id_destinataire = :id_user AND est_lu = 0";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['id_user' => $data->id_user]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode(["success" => true, "non_lus" => $result['total']]);
    } catch(PDOException $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
}
?>