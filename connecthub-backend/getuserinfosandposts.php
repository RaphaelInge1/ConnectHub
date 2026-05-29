<?php
// Fichier : connecthub-backend/getuserinfosandposts.php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// 1. On utilise le fichier centralisé pour la connexion au bon port !
require_once 'db_config.php';

if (isset($_GET['id_user'])) {
    try {
        $userId = $_GET['id_user'];

        // 2. Récupération de l'utilisateur (avec grade_certification inclus)
        $stmt = $pdo->prepare("
            SELECT id_user, pseudo, email, mot_de_passe, role, est_premium, date_inscription, bio, profile_picture, universite, est_prive, grade_certification
            FROM Utilisateur
            WHERE id_user = ?
        ");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si l'utilisateur n'existe pas
        if (!$user) {
            echo json_encode(["error" => "Utilisateur introuvable."]);
            exit;
        }

        // 3. Récupération des publications avec LIKES et COMMENTAIRES
        $stmtPosts = $pdo->prepare("
            SELECT p.id_post, p.contenu, p.date_publication, p.id_user, p.id_fil,
                   (SELECT COUNT(*) FROM Interaction WHERE id_post = p.id_post AND type_interaction = 'like') AS nb_likes,
                   (SELECT COUNT(*) FROM Interaction WHERE id_post = p.id_post AND type_interaction = 'commentaire') AS nb_commentaires
            FROM Publication p
            WHERE p.id_user = ?
            ORDER BY p.date_publication DESC
        ");
        $stmtPosts->execute([$userId]);
        $posts = $stmtPosts->fetchAll(PDO::FETCH_ASSOC);

        // 4. Récupération de TOUS les médias reliés à ces publications
        if (count($posts) > 0) {
            $postIds = array_column($posts, 'id_post');
            $placeholders = implode(',', array_fill(0, count($postIds), '?'));
            
            $stmtMedia = $pdo->prepare("SELECT * FROM Media_Publication WHERE id_post IN ($placeholders)");
            $stmtMedia->execute($postIds);
            $allMedias = $stmtMedia->fetchAll(PDO::FETCH_ASSOC);
            
            // Regroupement des médias par ID de publication
            $mediasByPost = [];
            foreach($allMedias as $m) {
                $mediasByPost[$m['id_post']][] = $m;
            }
            
            // Liaison des médias à chaque post correspondant
            foreach($posts as &$p) {
                $p['medias'] = $mediasByPost[$p['id_post']] ?? [];
            }
        }

        // 5. Envoi du JSON pur
        echo json_encode([
            "user" => $user,
            "posts" => $posts
        ]);

    } catch(PDOException $e) {
        echo json_encode([
            "error" => "Erreur SQL : " . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "error" => "ID utilisateur manquant dans la requête."
    ]);
}
?>