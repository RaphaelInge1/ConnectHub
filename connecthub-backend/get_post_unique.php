<?php
header("Access-Control-Allow-Origin: *"); header("Content-Type: application/json; charset=UTF-8"); require_once 'db_config.php';
$id_post = $_GET['id_post'] ?? 0;
if($id_post) {
    $stmt = $pdo->prepare("SELECT p.*, u.pseudo, u.profile_picture FROM Publication p JOIN Utilisateur u ON p.id_user = u.id_user WHERE p.id_post = ?");
    $stmt->execute([$id_post]);
    echo json_encode(["success" => true, "post" => $stmt->fetch(PDO::FETCH_ASSOC)]);
}
?>