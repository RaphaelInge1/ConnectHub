<?php
// Fichier : connecthub-backend/getuserinfosandposts.php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

if (isset($_GET['id_user'])) {
    try {
        $userId = $_GET['id_user'];
        $id_visiteur = $_GET['id_visiteur'] ?? 0; // SÉCURITÉ : Qui regarde le profil ?

        // SÉCURITÉ ANTI-BLOQUÉS : On empêche l'accès si l'un a bloqué l'autre
        if ($id_visiteur > 0 && $id_visiteur != $userId) {
            $stmtBlock = $pdo->prepare("SELECT * FROM Utilisateur_Bloque WHERE (id_bloqueur = ? AND id_bloque = ?) OR (id_bloqueur = ? AND id_bloque = ?)");
            $stmtBlock->execute([$id_visiteur, $userId, $userId, $id_visiteur]);
            if ($stmtBlock->fetch()) {
                echo json_encode(["error" => "Ce profil est indisponible."]);
                exit;
            }
        }

        // 1. Récupération de l'utilisateur
        $stmt = $pdo->prepare("SELECT id_user, pseudo, email, mot_de_passe, role, est_premium, date_inscription, bio, profile_picture, universite, est_prive, grade_certification FROM Utilisateur WHERE id_user = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            echo json_encode(["error" => "Utilisateur introuvable."]);
            exit;
        }

        // PRÉPARATION DU FILTRE : Les bloqués n'apparaissent pas dans les abonnés
        $blockFilter = "";
        $paramsAbos = [$userId];
        if ($id_visiteur > 0) {
            $blockFilter = " AND u.id_user NOT IN (SELECT id_bloque FROM Utilisateur_Bloque WHERE id_bloqueur = ?) 
                             AND u.id_user NOT IN (SELECT id_bloqueur FROM Utilisateur_Bloque WHERE id_bloque = ?) ";
            $paramsAbos[] = $id_visiteur;
            $paramsAbos[] = $id_visiteur;
        }

        // 2. Abonnés
        $stmtListAbonnes = $pdo->prepare("SELECT u.id_user, u.pseudo, u.profile_picture FROM Abonnement_User a JOIN Utilisateur u ON a.id_suiveur = u.id_user WHERE a.id_suivi = ? " . $blockFilter);
        $stmtListAbonnes->execute($paramsAbos);
        $liste_abonnes = $stmtListAbonnes->fetchAll(PDO::FETCH_ASSOC);
        $user['nb_abonnes'] = count($liste_abonnes);

        // Abonnements
        $stmtListAbos = $pdo->prepare("SELECT u.id_user, u.pseudo, u.profile_picture FROM Abonnement_User a JOIN Utilisateur u ON a.id_suivi = u.id_user WHERE a.id_suiveur = ? " . $blockFilter);
        $stmtListAbos->execute($paramsAbos);
        $liste_abonnements = $stmtListAbos->fetchAll(PDO::FETCH_ASSOC);
        $user['nb_abonnements'] = count($liste_abonnements);

        // 3. Récupération des publications
        $stmtPosts = $pdo->prepare("
            SELECT p.id_post, p.contenu, p.date_publication, p.id_user, p.id_fil, p.likes_actifs, p.coms_actifs, p.est_public,
                   (SELECT COUNT(*) FROM Interaction WHERE id_post = p.id_post AND type_interaction = 'like') AS nb_likes,
                   (SELECT COUNT(*) FROM Interaction WHERE id_post = p.id_post AND type_interaction = 'commentaire') AS nb_commentaires
            FROM Publication p
            WHERE p.id_user = ?
            ORDER BY p.date_publication DESC
        ");
        $stmtPosts->execute([$userId]);
        $posts = $stmtPosts->fetchAll(PDO::FETCH_ASSOC);

        // 4. Médias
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

        echo json_encode([
            "user" => $user,
            "posts" => $posts,
            "liste_abonnes" => $liste_abonnes,
            "liste_abonnements" => $liste_abonnements
        ]);

    } catch(PDOException $e) {
        echo json_encode(["error" => "Erreur SQL : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["error" => "ID utilisateur manquant."]);
}
?>