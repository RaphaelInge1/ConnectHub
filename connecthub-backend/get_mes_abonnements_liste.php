<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$id_user = $_GET['id_user'] ?? 0;

try {
    $stmtU = $pdo->prepare("SELECT au.id_suivi as id, u.pseudo, u.profile_picture, au.statut FROM Abonnement_User au JOIN Utilisateur u ON au.id_suivi = u.id_user WHERE au.id_suiveur = ?");
    $stmtU->execute([$id_user]);
    $users = $stmtU->fetchAll(PDO::FETCH_ASSOC);

    $stmtH = $pdo->prepare("SELECT hashtag FROM Abonnement_Hashtag WHERE id_user = ?");
    $stmtH->execute([$id_user]);
    $hashtags = $stmtH->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["success" => true, "users" => $users, "hashtags" => $hashtags]);
} catch(PDOException $e) { echo json_encode(["success" => false]); }
?>