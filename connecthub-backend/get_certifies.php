<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

try {
    $stmt = $pdo->query("SELECT id_user, pseudo, email, grade_certification FROM Utilisateur WHERE grade_certification IS NOT NULL ORDER BY pseudo ASC");
    echo json_encode(["success" => true, "certifies" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch(PDOException $e) { echo json_encode(["success" => false]); }
?>