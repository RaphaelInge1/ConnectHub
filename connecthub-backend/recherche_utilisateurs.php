<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(isset($data->id_user)) {
    try {
        $recherche = isset($data->recherche) ? trim($data->recherche) : "";
        
        // 1. RECHERCHE UTILISATEURS
        if ($recherche === "") {
            $queryU = "SELECT id_user, pseudo, universite, bio, profile_picture, est_prive FROM Utilisateur WHERE id_user != :id ORDER BY pseudo ASC LIMIT 10";
            $stmtU = $pdo->prepare($queryU);
            $stmtU->execute(['id' => $data->id_user]);
        } else {
            $terme = "%" . $recherche . "%";
            $queryU = "SELECT id_user, pseudo, universite, bio, profile_picture, est_prive FROM Utilisateur WHERE (pseudo LIKE :t OR universite LIKE :t) AND id_user != :id LIMIT 20";
            $stmtU = $pdo->prepare($queryU);
            $stmtU->execute(['t' => $terme, 'id' => $data->id_user]);
        }
        $utilisateurs = $stmtU->fetchAll(PDO::FETCH_ASSOC);

        // 2. HASHTAGS (Suggestions populaires)
        $hashtags = [];
        if ($recherche === "") {
            $queryH = "SELECT hashtag, COUNT(*) as popularite FROM Abonnement_Hashtag GROUP BY hashtag ORDER BY popularite DESC LIMIT 10";
            $stmtH = $pdo->query($queryH);
            $hashtags = $stmtH->fetchAll(PDO::FETCH_ASSOC);
        }

        // 3. RECUPERER MES ABONNEMENTS ACTUELS (Pour l'interface utilisateur)
        $stmtAboU = $pdo->prepare("SELECT id_suivi, statut FROM Abonnement_User WHERE id_suiveur = :id");
        $stmtAboU->execute(['id' => $data->id_user]);
        $abonnements_users = $stmtAboU->fetchAll(PDO::FETCH_KEY_PAIR); // Clé = id_suivi, Valeur = statut (valide/attente)

        $stmtAboH = $pdo->prepare("SELECT hashtag FROM Abonnement_Hashtag WHERE id_user = :id");
        $stmtAboH->execute(['id' => $data->id_user]);
        $abonnements_hashtags = $stmtAboH->fetchAll(PDO::FETCH_COLUMN); // Tableau simple des tags suivis

        echo json_encode([
            "success" => true, 
            "utilisateurs" => $utilisateurs, 
            "hashtags" => $hashtags,
            "mes_abos_users" => $abonnements_users,
            "mes_abos_hash" => $abonnements_hashtags
        ]);

    } catch(PDOException $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "ID Utilisateur manquant."]);
}
?>