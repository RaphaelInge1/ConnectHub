<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

$suiveur = $_GET['id_suiveur'] ?? 0;
$suivi = $_GET['id_suivi'] ?? 0;

try {
    $stmt = $pdo->prepare("SELECT statut FROM Abonnement_User WHERE id_suiveur = :suiveur AND id_suivi = :suivi");
    $stmt->execute(['suiveur' => $suiveur, 'suivi' => $suivi]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode(["success" => true, "statut" => $res ? $res['statut'] : "aucun"]);
} catch(PDOException $e) {
    echo json_encode(["success" => false]);
}
?>