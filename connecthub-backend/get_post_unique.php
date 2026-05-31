<?php
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
require_once 'db_config.php';

$id_post = $_GET['id_post'] ?? 0;

if($id_post) {
    try {
        $stmt = $pdo->prepare("SELECT p.*, u.pseudo, u.profile_picture, u.grade_certification FROM Publication p JOIN Utilisateur u ON p.id_user = u.id_user WHERE p.id_post = ?");
        $stmt->execute([$id_post]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($post) {
            // NOUVEAU : On récupère toutes les images/fichiers de ce post
            $stmtMedia = $pdo->prepare("SELECT * FROM Media_Publication WHERE id_post = ?");
            $stmtMedia->execute([$id_post]);
            $post['medias'] = $stmtMedia->fetchAll(PDO::FETCH_ASSOC);
        }

        echo json_encode(["success" => true, "post" => $post]);
    } catch(PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur SQL"]);
    }
}
?>