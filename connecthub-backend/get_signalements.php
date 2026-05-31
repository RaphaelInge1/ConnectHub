<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

try {
    $query = "SELECT s.id_signalement, s.motif, s.date_signalement, 
                     p.id_post, p.contenu, 
                     u1.pseudo AS signaleur, 
                     u2.pseudo AS auteur, u2.id_user AS id_auteur
              FROM Signalement s
              JOIN Publication p ON s.id_post = p.id_post
              JOIN Utilisateur u1 ON s.id_user = u1.id_user
              JOIN Utilisateur u2 ON p.id_user = u2.id_user
              WHERE s.statut = 'en_attente'
              ORDER BY s.date_signalement ASC";
              
    $stmt = $pdo->query($query);
    echo json_encode(["success" => true, "signalements" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch(PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>