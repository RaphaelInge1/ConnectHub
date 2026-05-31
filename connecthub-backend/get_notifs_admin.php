<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

try {
    // 1. On compte les demandes de certification
    $stmtCertif = $pdo->query("SELECT COUNT(*) FROM Demande_Certification WHERE statut = 'attente'");
    $countCertif = $stmtCertif->fetchColumn();
    
    // 2. On compte les signalements
    $stmtSig = $pdo->query("SELECT COUNT(*) FROM Signalement WHERE statut = 'en_attente'");
    $countSig = $stmtSig->fetchColumn();
    
    // La pastille rouge affichera le total des deux !
    echo json_encode([
        "success" => true, 
        "demandes_en_attente" => ($countCertif + $countSig)
    ]);
} catch(PDOException $e) { 
    echo json_encode(["success" => false]); 
}
?>