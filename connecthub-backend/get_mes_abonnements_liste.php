<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

$id_user = $_GET['id_user'] ?? 0;

if($id_user) {
    try {
        // 1. Récupérer les utilisateurs suivis
        $stmt = $pdo->prepare("SELECT u.id_user as id, u.pseudo, a.statut FROM Abonnement_User a JOIN Utilisateur u ON a.id_suivi = u.id_user WHERE a.id_suiveur = ?");
        $stmt->execute([$id_user]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 2. Récupérer les hashtags suivis
        $stmtH = $pdo->prepare("SELECT hashtag FROM Abonnement_Hashtag WHERE id_user = ?");
        $stmtH->execute([$id_user]);
        $hashtags = $stmtH->fetchAll(PDO::FETCH_COLUMN);

        echo json_encode(["success" => true, "users" => $users, "hashtags" => $hashtags]);
    } catch(PDOException $e) { 
        echo json_encode(["success" => false]); 
    }
}
?>