<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->pseudo) && !empty($data->email) && !empty($data->password) && !empty($data->role)) {   
    // 1. On vérifie si le compte existe
    $checkQuery = "SELECT id_user FROM Utilisateur WHERE email = :email OR pseudo = :pseudo";
    $stmtCheck = $pdo->prepare($checkQuery);
    $stmtCheck->execute(['email' => $data->email, 'pseudo' => $data->pseudo]);
    
    if($stmtCheck->rowCount() > 0) {
        echo json_encode(["success" => false, "message" => "Ce pseudo ou cet email est déjà utilisé !"]);
        exit;
    }

    // On transforme le "true/false" de React en "1/0" pour MySQL
    $premiumValue = (isset($data->estPremium) && $data->estPremium == true) ? 1 : 0;

    // 2. On insère le nouvel utilisateur
    $query = "INSERT INTO Utilisateur (pseudo, email, mot_de_passe, universite, role, est_premium, date_inscription) 
              VALUES (:pseudo, :email, :mdp, :univ, :role, :premium, NOW())";
              
    $stmt = $pdo->prepare($query);
    $result = $stmt->execute([
        'pseudo' => $data->pseudo,
        'email' => $data->email,
        'mdp' => $data->password,
        'univ' => $data->universite,
        'role' => $data->role,
        'premium' => $premiumValue
    ]);

    if($result) {
        // LE COUP DE MAÎTRE : Si l'utilisateur a pris le Premium, on génère une trace de paiement !
        if($premiumValue == 1) {
            // On récupère l'ID du gars qui vient juste de s'inscrire
            $id_nouveau_user = $pdo->lastInsertId(); 
            
            // On ajoute une ligne dans TA table Paiement
            $queryPaiement = "INSERT INTO Paiement (montant, methode_paiement, id_user, date_transaction) 
                              VALUES (9.99, 'Carte Bancaire', :id_user, NOW())";
            $stmtPaiement = $pdo->prepare($queryPaiement);
            $stmtPaiement->execute(['id_user' => $id_nouveau_user]);
        }

        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Erreur lors de la création du compte."]);
    }

} else {
    echo json_encode(["success" => false, "message" => "Veuillez remplir tous les champs obligatoires."]);
}
?>