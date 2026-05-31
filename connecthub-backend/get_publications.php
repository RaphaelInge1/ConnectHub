<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

$type = $_GET['type'] ?? 'public';
$id_user = $_GET['id_user'] ?? 0;

try {
    // 1. On récupère la liste exacte des hashtags que l'utilisateur suit
    $stmtHash = $pdo->prepare("SELECT hashtag FROM Abonnement_Hashtag WHERE id_user = ?");
    $stmtHash->execute([$id_user]);
    $mes_hashtags = $stmtHash->fetchAll(PDO::FETCH_COLUMN);

    // 2. On récupère les publications selon le filtre
    if ($type === 'abonnements' && $id_user > 0) {
        $query = "SELECT DISTINCT p.*, u.pseudo, u.profile_picture, u.est_prive, u.grade_certification,
                  (SELECT COUNT(*) FROM Interaction WHERE id_post = p.id_post AND type_interaction = 'like') AS nb_likes,
                  (SELECT COUNT(*) FROM Interaction WHERE id_post = p.id_post AND type_interaction = 'commentaire') AS nb_commentaires
                  FROM Publication p 
                  JOIN Utilisateur u ON p.id_user = u.id_user
                  LEFT JOIN Abonnement_User au ON p.id_user = au.id_suivi AND au.id_suiveur = :id AND au.statut = 'valide'
                  LEFT JOIN Abonnement_Hashtag ah ON p.contenu LIKE CONCAT('%#', ah.hashtag, '%') AND ah.id_user = :id
                  WHERE au.id_suiveur IS NOT NULL OR (ah.id_user IS NOT NULL AND u.est_prive = 0) OR p.id_user = :id
                  ORDER BY p.date_publication DESC";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['id' => $id_user]);
    } else {
        // Fil Global : Tout ce qui est public
        $query = "SELECT p.*, u.pseudo, u.profile_picture, u.est_prive, u.grade_certification,
                  (SELECT COUNT(*) FROM Interaction WHERE id_post = p.id_post AND type_interaction = 'like') AS nb_likes,
                  (SELECT COUNT(*) FROM Interaction WHERE id_post = p.id_post AND type_interaction = 'commentaire') AS nb_commentaires
                  FROM Publication p 
                  JOIN Utilisateur u ON p.id_user = u.id_user 
                  WHERE u.est_prive = 0 OR p.id_user = :id 
                  ORDER BY p.date_publication DESC";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['id' => $id_user]);
    }
    
    $publications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Récupération des images / fichiers joints
    if (count($publications) > 0) {
        $postIds = array_column($publications, 'id_post');
        $placeholders = implode(',', array_fill(0, count($postIds), '?'));
        $stmtMedia = $pdo->prepare("SELECT * FROM Media_Publication WHERE id_post IN ($placeholders)");
        $stmtMedia->execute($postIds);
        $allMedias = $stmtMedia->fetchAll(PDO::FETCH_ASSOC);
        
        $mediasByPost = [];
        foreach($allMedias as $m) { $mediasByPost[$m['id_post']][] = $m; }
        foreach($publications as &$p) { $p['medias'] = $mediasByPost[$p['id_post']] ?? []; }
    }

    // On renvoie les posts ET les hashtags de l'utilisateur pour le Frontend
    echo json_encode([
        "success" => true, 
        "publications" => $publications,
        "mes_hashtags" => $mes_hashtags
    ]);
} catch(PDOException $e) { echo json_encode(["success" => false]); }
?>