<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

if(isset($data->identifiant) && isset($data->password)) {
    
    // 1. Récupération de l'utilisateur
    $query = "SELECT * FROM Utilisateur WHERE email = :identifiant OR pseudo = :identifiant";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['identifiant' => $data->identifiant]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Vérification de l'existence et du mot de passe
    if($user && $user['mot_de_passe'] === $data->password) {
        
        // 3. VÉRIFICATION DU BANISSEMENT (Avant de valider la connexion)
        if (!empty($user['banni_jusqu_a']) && strtotime($user['banni_jusqu_a']) > time()) {
            echo json_encode([
                "success" => false, 
                "message" => "Ce compte est bloqué jusqu'au : " . date('d/m/Y H:i', strtotime($user['banni_jusqu_a']))
            ]);
            exit; // On arrête tout ici
        }

        // 4. Si tout est OK, on renvoie les infos de session
        echo json_encode([
            "success" => true, 
            "role" => $user['role'],
            "id_user" => $user['id_user'],
            "pseudo" => $user['pseudo']
        ]);

    } else {
        echo json_encode(["success" => false, "message" => "Identifiant ou mot de passe incorrect."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes."]);
}
?>