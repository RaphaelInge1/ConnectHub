<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->action) && !empty($data->id_user) && !empty($data->id_groupe)) {
    try {
        // Vérification des droits d'administration de l'utilisateur
        $queryRole = "SELECT role_groupe FROM Membre_Groupe WHERE id_groupe = :g AND id_user = :u";
        $stmtRole = $pdo->prepare($queryRole);
        $stmtRole->execute(['g' => $data->id_groupe, 'u' => $data->id_user]);
        $monRole = $stmtRole->fetch(PDO::FETCH_ASSOC);
        $estAdmin = ($monRole && $monRole['role_groupe'] === 'admin');
        
        // Récupération des données du groupe (Informations, Membres, Invitations)
        if($data->action === 'get_infos') {
            $stmtInfos = $pdo->prepare("SELECT id_createur, description, profile_picture FROM Groupe_Discussion WHERE id_groupe = :g");
            $stmtInfos->execute(['g' => $data->id_groupe]);
            $infosGlobales = $stmtInfos->fetch(PDO::FETCH_ASSOC);

            $stmtMembres = $pdo->prepare("SELECT u.id_user, u.pseudo, mg.role_groupe, mg.mute_until FROM Membre_Groupe mg JOIN Utilisateur u ON mg.id_user = u.id_user WHERE mg.id_groupe = :g ORDER BY mg.role_groupe ASC");
            $stmtMembres->execute(['g' => $data->id_groupe]);
            $membres = $stmtMembres->fetchAll(PDO::FETCH_ASSOC);

            $invitations = [];
            if($estAdmin) {
                $stmtInv = $pdo->prepare("SELECT i.id_invitation, u.pseudo AS invite, i.statut FROM Invitation_Groupe i JOIN Utilisateur u ON i.id_destinataire = u.id_user WHERE i.id_groupe = :g");
                $stmtInv->execute(['g' => $data->id_groupe]);
                $invitations = $stmtInv->fetchAll(PDO::FETCH_ASSOC);
            }
            
            echo json_encode([
                "success" => true, 
                "infos" => $infosGlobales,
                "membres" => $membres, 
                "invitations" => $invitations,
                "mon_role" => $monRole['role_groupe']
            ]);
            exit;
        }

        // Modification des informations du groupe (Photo et Description)
        if($data->action === 'modifier_infos') {
            if(!$estAdmin) throw new Exception("Autorisation refusée. Seul un administrateur peut modifier le groupe.");
            
            $nouvellePp = isset($data->profile_picture) ? $data->profile_picture : null;
            $nouvelleDesc = isset($data->description) ? $data->description : null;

            $stmtUpdate = $pdo->prepare("UPDATE Groupe_Discussion SET profile_picture = :pp, description = :desc WHERE id_groupe = :g");
            $stmtUpdate->execute(['pp' => $nouvellePp, 'desc' => $nouvelleDesc, 'g' => $data->id_groupe]);

            echo json_encode(["success" => true, "message" => "Informations du groupe mises à jour."]);
            exit;
        }

        // Ajout d'un utilisateur au groupe
        if($data->action === 'ajouter' && !empty($data->pseudo_cible)) {
            if(!$estAdmin) throw new Exception("Autorisation refusée. Vous devez être administrateur de ce groupe.");
            
            $pseudoPropre = trim($data->pseudo_cible);
            $stmtCible = $pdo->prepare("SELECT id_user FROM Utilisateur WHERE pseudo = :p");
            $stmtCible->execute(['p' => $pseudoPropre]);
            $cible = $stmtCible->fetch(PDO::FETCH_ASSOC);
            if(!$cible) throw new Exception("L'utilisateur '" . $pseudoPropre . "' est introuvable.");
            
            $stmtCheck = $pdo->prepare("SELECT id_user FROM Membre_Groupe WHERE id_groupe = :g AND id_user = :u");
            $stmtCheck->execute(['g' => $data->id_groupe, 'u' => $cible['id_user']]);
            if($stmtCheck->fetch()) throw new Exception("Cet utilisateur est déjà présent dans le groupe.");

            $stmtInsert = $pdo->prepare("INSERT INTO Membre_Groupe (id_groupe, id_user, role_groupe) VALUES (:g, :dest, 'membre')");
            $stmtInsert->execute(['g' => $data->id_groupe, 'dest' => $cible['id_user']]);
            
            $stmtUpdateInv = $pdo->prepare("UPDATE Invitation_Groupe SET statut = 'Acceptee' WHERE id_groupe = :g AND id_destinataire = :dest");
            $stmtUpdateInv->execute(['g' => $data->id_groupe, 'dest' => $cible['id_user']]);

            echo json_encode(["success" => true, "message" => "L'utilisateur a été ajouté au groupe avec succès."]);
            exit;
        }

        // Restriction de l'envoi de messages (Mute)
        if($data->action === 'mute' && !empty($data->id_cible) && isset($data->duree_minutes)) {
            if(!$estAdmin) throw new Exception("Seul un administrateur peut restreindre un membre.");
            $queryMute = "UPDATE Membre_Groupe SET mute_until = DATE_ADD(NOW(), INTERVAL :minutes MINUTE) WHERE id_groupe = :g AND id_user = :c";
            $stmtMute = $pdo->prepare($queryMute);
            $stmtMute->execute(['minutes' => $data->duree_minutes, 'g' => $data->id_groupe, 'c' => $data->id_cible]);
            echo json_encode(["success" => true, "message" => "Utilisateur restreint."]);
            exit;
        }

        // Expulsion d'un membre du groupe
        if($data->action === 'expulser' && !empty($data->id_cible)) {
            if(!$estAdmin) throw new Exception("Autorisation refusée.");
            $pdo->prepare("DELETE FROM Membre_Groupe WHERE id_groupe = :g AND id_user = :c")->execute(['g' => $data->id_groupe, 'c' => $data->id_cible]);
            echo json_encode(["success" => true]);
            exit;
        }

        // Suppression définitive du groupe
        if($data->action === 'supprimer_groupe') {
            if(!$estAdmin) throw new Exception("Autorisation refusée. Seul un administrateur peut supprimer le groupe.");
            $pdo->prepare("DELETE FROM Groupe_Discussion WHERE id_groupe = :g")->execute(['g' => $data->id_groupe]);
            echo json_encode(["success" => true, "message" => "Le groupe a été supprimé."]);
            exit;
        }

        // Quitter un groupe de son plein gré
        if($data->action === 'quitter') {
            $pdo->prepare("DELETE FROM Membre_Groupe WHERE id_groupe = :g AND id_user = :u")->execute(['g' => $data->id_groupe, 'u' => $data->id_user]);
            echo json_encode(["success" => true, "message" => "Vous avez quitté le groupe."]);
            exit;
        }

        echo json_encode(["success" => false, "message" => "Action invalide."]);

    } catch(Exception $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Requête incomplète."]);
}
?>