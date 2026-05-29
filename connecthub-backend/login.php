<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// MAGIE : On importe la connexion depuis notre fichier central !
require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

if(isset($data->email) && isset($data->password)) {
    
    $query = "SELECT * FROM Utilisateur WHERE email = :email";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['email' => $data->email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && $user['mot_de_passe'] === $data->password) {
        // NOUVEAU : On renvoie l'ID et le pseudo à React !
        echo json_encode([
            "success" => true, 
            "role" => $user['role'],
            "id_user" => $user['id_user'],
            "pseudo" => $user['pseudo']
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Email ou mot de passe incorrect."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes."]);
}
?>