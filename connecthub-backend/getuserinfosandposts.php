<?php

header('Content-Type: application/json');

$host = "localhost";
$dbname = "connecthub";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ID utilisateur récupéré dans l'URL   !!IMPORTANT!!
    $userId = $_GET['id_user'];

    //Recup utilisateur
    $stmt = $pdo->prepare("
        SELECT id_user, pseudo, email, mot_de_passe, role, est_premium, date_inscription, bio, profile_picture, universite
        FROM Utilisateur
        WHERE id_user = ?
    ");

    $stmt->execute([$userId]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Recup posts
    $stmtPosts = $pdo->prepare("
        SELECT id_post, contenu, type_media, url_fichier, date_publication, id_user, id_fil
        FROM Publication
        WHERE id_user = ?
        ORDER BY date_publication DESC
    ");

    $stmtPosts->execute([$userId]);

    $posts = $stmtPosts->fetchAll(PDO::FETCH_ASSOC);

    // envoi json
    echo json_encode([
        "user" => $user,
        "posts" => $posts
    ]);

} catch(PDOException $e) {
    echo json_encode([
        "error" => $e->getMessage()
    ]);
}
?>

<!-- pour les publications
SELECT
    p.id_post,
    p.contenu,
    p.type_media,
    p.url_fichier,
    p.date_publication,

    u.pseudo,
    u.profile_picture,

    (
        SELECT COUNT(*)
        FROM Interaction i
        WHERE i.id_post = p.id_post
        AND i.type = 'like'
    ) as likes

FROM Publication p

JOIN Utilisateur u
ON p.id_user = u.id_user

WHERE p.id_user = ?

ORDER BY p.date_publication DESC
-->