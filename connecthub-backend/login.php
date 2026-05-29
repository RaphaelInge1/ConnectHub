<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// MAGIE : On importe la connexion depuis notre fichier central !
require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

if(isset($data->email) && isset($data->password)) {
    
    // Le reste du code ne change pas, la variable $pdo vient de db_config.php !
    $query = "SELECT * FROM Utilisateur WHERE email = :email";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['email' => $data->email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && $user['mot_de_passe'] === $data->password) {
        echo json_encode(["success" => true, "role" => $user['role']]);
    } else {
        echo json_encode(["success" => false, "message" => "Email ou mot de passe incorrect."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes."]);
}
?>