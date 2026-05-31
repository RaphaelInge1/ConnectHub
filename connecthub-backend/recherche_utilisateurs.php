<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

$recherche = $data->recherche ?? '';
$id_user = $data->id_user ?? 0;

try {
    // 1. RECHERCHE UTILISATEURS (AVEC LE FILTRE ANTI-BLOCAGE)
    $queryUsers = "SELECT id_user, pseudo, profile_picture, est_prive, universite 
                   FROM Utilisateur 
                   WHERE pseudo LIKE :recherche 
                   AND id_user != :id_user
                   AND id_user NOT IN (SELECT id_bloque FROM Utilisateur_Bloque WHERE id_bloqueur = :id_user)
                   AND id_user NOT IN (SELECT id_bloqueur FROM Utilisateur_Bloque WHERE id_bloque = :id_user)
                   LIMIT 20";
    $stmtUsers = $pdo->prepare($queryUsers);
    $stmtUsers->execute(['recherche' => "%$recherche%", 'id_user' => $id_user]);
    $utilisateurs = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);

    // 2. RECHERCHE HASHTAGS
    $hashtags = [];
    if (!empty($recherche)) {
        $hashtags[] = ["hashtag" => str_replace('#', '', $recherche)];
    }

    // 3. RECUPERER LES STATUTS D'ABONNEMENTS (Pour que les boutons React affichent "Abonné" / "S'abonner")
    $mes_abos_users = [];
    $stmtAbos = $pdo->prepare("SELECT id_suivi, statut FROM Abonnement_User WHERE id_suiveur = ?");
    $stmtAbos->execute([$id_user]);
    while($row = $stmtAbos->fetch(PDO::FETCH_ASSOC)) {
        $mes_abos_users[$row['id_suivi']] = $row['statut'];
    }

    $stmtAbosHash = $pdo->prepare("SELECT hashtag FROM Abonnement_Hashtag WHERE id_user = ?");
    $stmtAbosHash->execute([$id_user]);
    $mes_abos_hash = $stmtAbosHash->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode([
        "success" => true,
        "utilisateurs" => $utilisateurs,
        "hashtags" => $hashtags,
        "mes_abos_users" => $mes_abos_users,
        "mes_abos_hash" => $mes_abos_hash
    ]);
} catch(PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>