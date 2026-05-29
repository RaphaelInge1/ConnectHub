<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$id_post = $_GET['id_post'] ?? 0;

if($id_post) {
    try {
        $stmt = $pdo->prepare("SELECT i.contenu, i.date_interaction, u.pseudo, u.profile_picture FROM Interaction i JOIN Utilisateur u ON i.id_user = u.id_user WHERE i.id_post = ? AND i.type_interaction = 'commentaire' ORDER BY i.date_interaction ASC");
        $stmt->execute([$id_post]);
        echo json_encode(["success" => true, "commentaires" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    } catch(PDOException $e) { echo json_encode(["success" => false]); }
}
?>