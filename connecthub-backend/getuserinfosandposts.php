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

        // 2. Récupération de l'utilisateur (avec la fameuse virgule corrigée)
        $stmt = $pdo->prepare("
            SELECT id_user, pseudo, email, mot_de_passe, role, est_premium, date_inscription, bio, profile_picture, universite, est_prive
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

        // 3. Récupération des publications
        $stmtPosts = $pdo->prepare("
            SELECT id_post, contenu, type_media, url_fichier, date_publication, id_user, id_fil
            FROM Publication
            WHERE id_user = ?
            ORDER BY date_publication DESC
        ");
        $stmtPosts->execute([$userId]);
        $posts = $stmtPosts->fetchAll(PDO::FETCH_ASSOC);

        // 4. Envoi du JSON pur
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
