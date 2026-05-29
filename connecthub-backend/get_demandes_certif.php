<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

try {
    $query = "SELECT d.*, u.pseudo FROM Demande_Certification d JOIN Utilisateur u ON d.id_user = u.id_user WHERE d.statut = 'attente' ORDER BY d.date_demande ASC";
    $stmt = $pdo->query($query);
    echo json_encode(["success" => true, "demandes" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch(PDOException $e) { echo json_encode(["success" => false]); }
?>