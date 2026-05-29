<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

try {
    // On récupère les fils de discussion ET le pseudo du créateur
    $query = "SELECT f.id_fil, f.nom_tag, f.description, f.date_creation, u.pseudo AS createur 
              FROM Fil_Discussion f
              JOIN Utilisateur u ON f.id_createur = u.id_user
              ORDER BY f.nom_tag ASC"; // On trie par ordre alphabétique
              
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    
    $fils = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["success" => true, "fils" => $fils]);
    
} catch(PDOException $exception) {
    echo json_encode(["success" => false, "message" => "Erreur SQL : " . $exception->getMessage()]);
}
?>