<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

try {
    // On compte le nombre de demandes en attente
    $stmt = $pdo->query("SELECT COUNT(*) FROM Demande_Certification WHERE statut = 'attente'");
    $count = $stmt->fetchColumn();
    
    echo json_encode(["success" => true, "demandes_en_attente" => $count]);
} catch(PDOException $e) { 
    echo json_encode(["success" => false]); 
}
?>