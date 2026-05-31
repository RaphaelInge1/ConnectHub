<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

if (isset($_GET['id_user'])) {
    try {
        $userId = $_GET['id_user'];

        $stmt = $pdo->prepare("SELECT id_user, pseudo, email, mot_de_passe, role, est_premium, date_inscription, bio, profile_picture, universite, est_prive, grade_certification FROM Utilisateur WHERE id_user = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) { echo json_encode(["error" => "Utilisateur introuvable."]); exit; }

        // COMPTER ET LISTER LES ABONNÉS
        $stmtAbonnes = $pdo->prepare("SELECT COUNT(*) FROM Abonnement_User WHERE id_suivi = ?");
        $stmtAbonnes->execute([$userId]);
        $user['nb_abonnes'] = $stmtAbonnes->fetchColumn();

        $stmtListAbonnes = $pdo->prepare("SELECT u.id_user, u.pseudo, u.profile_picture FROM Abonnement_User a JOIN Utilisateur u ON a.id_suiveur = u.id_user WHERE a.id_suivi = ?");
        $stmtListAbonnes->execute([$userId]);
        $liste_abonnes = $stmtListAbonnes->fetchAll(PDO::FETCH_ASSOC);

        // COMPTER ET LISTER LES ABONNEMENTS
        $stmtAbonnements = $pdo->prepare("SELECT COUNT(*) FROM Abonnement_User WHERE id_suiveur = ?");
        $stmtAbonnements->execute([$userId]);
        $user['nb_abonnements'] = $stmtAbonnements->fetchColumn();

        $stmtListAbos = $pdo->prepare("SELECT u.id_user, u.pseudo, u.profile_picture FROM Abonnement_User a JOIN Utilisateur u ON a.id_suivi = u.id_user WHERE a.id_suiveur = ?");
        $stmtListAbos->execute([$userId]);
        $liste_abonnements = $stmtListAbos->fetchAll(PDO::FETCH_ASSOC);

        // PUBLICATIONS
        $stmtPosts = $pdo->prepare("
            SELECT p.id_post, p.contenu, p.date_publication, p.id_user, p.id_fil,
                   (SELECT COUNT(*) FROM Interaction WHERE id_post = p.id_post AND type_interaction = 'like') AS nb_likes,
                   (SELECT COUNT(*) FROM Interaction WHERE id_post = p.id_post AND type_interaction = 'commentaire') AS nb_commentaires
            FROM Publication p WHERE p.id_user = ? ORDER BY p.date_publication DESC
        ");
        $stmtPosts->execute([$userId]);
        $posts = $stmtPosts->fetchAll(PDO::FETCH_ASSOC);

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

    } catch(PDOException $e) { echo json_encode(["error" => "Erreur SQL"]); }
} else { echo json_encode(["error" => "ID manquant."]); }
?>