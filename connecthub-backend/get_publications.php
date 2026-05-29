<?php
// get_publications.php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

try {
    $query = "SELECT p.id_post, p.contenu, p.type_media, p.url_fichier, p.date_publication, p.id_user, u.pseudo AS username 
              FROM Publication p 
              JOIN Utilisateur u ON p.id_user = u.id_user 
              ORDER BY p.date_publication DESC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $publications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "publications" => $publications
    ]);
} catch(PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Erreur lors du chargement : " . $e->getMessage()
    ]);
}
?>