<?php
// On autorise React à discuter avec PHP
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// 1. Connexion à la base de données WampServer (par défaut : root, sans mot de passe)
$host = 'localhost';
$db_name = 'nom_de_ta_base'; // <-- À CHANGER
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=" . $host . ";dbname=" . $db_name . ";charset=utf8", $username, $password);
} catch(PDOException $exception) {
    echo json_encode(["success" => false, "message" => "Erreur de connexion à la base de données."]);
    exit;
}

// 2. On récupère les données envoyées par React (email et mot de passe)
$data = json_decode(file_get_contents("php://input"));

if(isset($data->email) && isset($data->password)) {
    
    // 3. On cherche l'utilisateur dans la base
    // Attention : il faudra mettre les vrais noms de ta table et de tes colonnes !
    $query = "SELECT * FROM utilisateurs WHERE email = :email";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['email' => $data->email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 4. On vérifie si l'utilisateur existe ET si le mot de passe correspond
    if($user && $user['mot_de_passe'] === $data->password) {
        // C'est bon ! On renvoie un "OK" à React avec le rôle
        echo json_encode(["success" => true, "role" => $user['role']]);
    } else {
        // C'est faux ! On renvoie une erreur
        echo json_encode(["success" => false, "message" => "Email ou mot de passe incorrect."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes."]);
}
?>