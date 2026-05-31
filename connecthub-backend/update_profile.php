<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

// Récupération classique (car on utilise FormData)
$id_user = $_POST['id_user'] ?? null;
$pseudo = $_POST['pseudo'] ?? '';
$universite = $_POST['universite'] ?? '';
$bio = $_POST['bio'] ?? '';

if (!$id_user) {
    echo json_encode(['success' => false, 'message' => 'Utilisateur introuvable.']);
    exit;
}

try {
    $sqlExtra = "";
    $params = [$pseudo, $universite, $bio, $id_user];

    // Si une photo a été envoyée, on la traite
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $fileExt = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
        $newFileName = md5(time() . $id_user) . '.' . $fileExt;
        $destPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $destPath)) {
            $sqlExtra = ", profile_picture = ?";
            // On remplace le paramètre ID par le chemin, puis on remet l'ID à la fin
            $params = [$pseudo, $universite, $bio, 'uploads/' . $newFileName, $id_user];
        }
    }

    $sql = "UPDATE utilisateur SET pseudo = ?, universite = ?, bio = ? $sqlExtra WHERE id_user = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur SQL.']);
}
?>