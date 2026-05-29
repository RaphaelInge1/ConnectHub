<?php
header("Access-Control-Allow-Origin: *"); header("Content-Type: application/json; charset=UTF-8"); require_once 'db_config.php';
$stmt = $pdo->query("SELECT s.id_signalement, s.motif, s.date_signalement, p.id_post, p.contenu, p.id_user as id_auteur, u_auteur.pseudo as auteur_pseudo, u_sign.pseudo as signaleur_pseudo FROM Signalement s JOIN Publication p ON s.id_post = p.id_post JOIN Utilisateur u_auteur ON p.id_user = u_auteur.id_user JOIN Utilisateur u_sign ON s.id_signaleur = u_sign.id_user ORDER BY s.date_signalement DESC");
echo json_encode(["success" => true, "signalements" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
?>