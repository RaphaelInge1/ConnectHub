<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_user) && !empty($data->nom_groupe)) {
    try {
        $description = !empty($data->description) ? $data->description : null;
        $profile_picture = !empty($data->profile_picture) ? $data->profile_picture : null;

        $queryGroupe = "INSERT INTO Groupe_Discussion (nom, description, profile_picture, id_createur, date_creation) VALUES (:nom, :desc, :pp, :id_user, NOW())";
        $stmtGroupe = $pdo->prepare($queryGroupe);
        $stmtGroupe->execute([
            'nom' => $data->nom_groupe, 
            'desc' => $description,
            'pp' => $profile_picture,
            'id_user' => $data->id_user
        ]);
        
        $id_groupe = $pdo->lastInsertId();

        // Attribution du rôle administrateur au créateur
        $queryMembre = "INSERT INTO Membre_Groupe (id_groupe, id_user, role_groupe) VALUES (:id_groupe, :id_user, 'admin')";
        $stmtMembre = $pdo->prepare($queryMembre);
        $stmtMembre->execute(['id_groupe' => $id_groupe, 'id_user' => $data->id_user]);

        echo json_encode(["success" => true, "message" => "Groupe créé avec succès."]);
    } catch(PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes."]);
}
?>