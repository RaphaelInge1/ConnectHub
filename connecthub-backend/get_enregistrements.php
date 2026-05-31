<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

$id_user = $_GET['id_user'] ?? null;
$id_dossier = $_GET['id_dossier'] ?? 'tous';

if (!$id_user) {
    echo json_encode(["success" => false, "message" => "id_user manquant", "posts" => []]);
    exit;
}

try {
    $query = "SELECT p.*, u.pseudo, u.profile_picture, u.grade_certification, e.id_dossier,
              (SELECT COUNT(*) FROM Interaction WHERE id_post = p.id_post AND type_interaction = 'like') AS nb_likes,
              (SELECT COUNT(*) FROM Interaction WHERE id_post = p.id_post AND type_interaction = 'commentaire') AS nb_commentaires
              FROM Publication p
              JOIN Enregistrement e ON p.id_post = e.id_post
              JOIN Utilisateur u ON p.id_user = u.id_user
              WHERE e.id_user = :id_user";
    
    $params = ['id_user' => $id_user];

    // LA MAGIE DU FILTRE DOSSIER EST ICI :
    if ($id_dossier !== 'tous') {
        if ($id_dossier === '0' || $id_dossier === 'null') {
            $query .= " AND e.id_dossier IS NULL";
        } else {
            $query .= " AND e.id_dossier = :id_dossier";
            $params['id_dossier'] = $id_dossier;
        }
    }

    $query .= " ORDER BY e.date_enregistrement DESC";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // On récupère les médias pour éviter l'écran blanc sur les favoris
    if (count($posts) > 0) {
        $postIds = array_column($posts, 'id_post');
        $placeholders = implode(',', array_fill(0, count($postIds), '?'));
        $stmtMedia = $pdo->prepare("SELECT * FROM Media_Publication WHERE id_post IN ($placeholders)");
        $stmtMedia->execute($postIds);
        $allMedias = $stmtMedia->fetchAll(PDO::FETCH_ASSOC);
        
        $mediasByPost = [];
        foreach($allMedias as $m) { $mediasByPost[$m['id_post']][] = $m; }
        foreach($posts as &$p) { $p['medias'] = $mediasByPost[$p['id_post']] ?? []; }
    }

    echo json_encode(["success" => true, "posts" => $posts]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>