<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_suiveur)) {
    try {
        // --- CAS 1 : ABONNEMENT À UN UTILISATEUR ---
        if(!empty($data->id_suivi)) {
            // Vérification si le compte ciblé est privé
            $stmtPrive = $pdo->prepare("SELECT est_prive FROM Utilisateur WHERE id_user = :suivi");
            $stmtPrive->execute(['suivi' => $data->id_suivi]);
            $cible = $stmtPrive->fetch(PDO::FETCH_ASSOC);
            
            $estPrive = ($cible && $cible['est_prive'] == 1);
            $statut = $estPrive ? 'attente' : 'valide';

            // Vérification de l'existence d'une relation
            $stmtCheck = $pdo->prepare("SELECT * FROM Abonnement_User WHERE id_suiveur = :suiveur AND id_suivi = :suivi");
            $stmtCheck->execute(['suiveur' => $data->id_suiveur, 'suivi' => $data->id_suivi]);
            
            if($stmtCheck->fetch()) {
                // S'il existe, c'est une demande de désabonnement (ou d'annulation de la demande)
                $stmtDel = $pdo->prepare("DELETE FROM Abonnement_User WHERE id_suiveur = :suiveur AND id_suivi = :suivi");
                $stmtDel->execute(['suiveur' => $data->id_suiveur, 'suivi' => $data->id_suivi]);
                echo json_encode(["success" => true, "action" => "desabonne", "type" => "user"]);
            } else {
                // Sinon on crée la relation
                $stmtAdd = $pdo->prepare("INSERT INTO Abonnement_User (id_suiveur, id_suivi, statut) VALUES (:suiveur, :suivi, :statut)");
                $stmtAdd->execute(['suiveur' => $data->id_suiveur, 'suivi' => $data->id_suivi, 'statut' => $statut]);
                echo json_encode(["success" => true, "action" => $statut === 'attente' ? "attente" : "abonne", "type" => "user"]);
            }
        } 
        
        // --- CAS 2 : ABONNEMENT À UN HASHTAG ---
        else if(!empty($data->hashtag)) {
            $hashtag = str_replace('#', '', trim($data->hashtag)); // Nettoyage de sécurité
            
            $stmtCheck = $pdo->prepare("SELECT * FROM Abonnement_Hashtag WHERE id_user = :user AND hashtag = :hash");
            $stmtCheck->execute(['user' => $data->id_suiveur, 'hash' => $hashtag]);
            
            if($stmtCheck->fetch()) {
                $stmtDel = $pdo->prepare("DELETE FROM Abonnement_Hashtag WHERE id_user = :user AND hashtag = :hash");
                $stmtDel->execute(['user' => $data->id_suiveur, 'hash' => $hashtag]);
                echo json_encode(["success" => true, "action" => "desabonne", "type" => "hashtag"]);
            } else {
                $stmtAdd = $pdo->prepare("INSERT INTO Abonnement_Hashtag (id_user, hashtag) VALUES (:user, :hash)");
                $stmtAdd->execute(['user' => $data->id_suiveur, 'hash' => $hashtag]);
                echo json_encode(["success" => true, "action" => "abonne", "type" => "hashtag"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Cible de l'abonnement manquante."]);
        }
    } catch(PDOException $e) { 
        echo json_encode(["success" => false, "message" => $e->getMessage()]); 
    }
}
?>