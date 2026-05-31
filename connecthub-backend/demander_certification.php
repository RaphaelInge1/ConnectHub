<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

$id_user = isset($_POST['id_user']) ? intval($_POST['id_user']) : 0;
$type_certif = isset($_POST['type_certif']) ? $_POST['type_certif'] : '';
$message = isset($_POST['message']) ? htmlspecialchars(strip_tags($_POST['message'])) : '';

$document_url = null;

if (!empty($_FILES['diplome']) && $_FILES['diplome']['error'] == UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['diplome']['tmp_name'];
    $fileName = $_FILES['diplome']['name'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $newFileName = md5(time() . $fileName) . '_diplome.' . $fileExtension;

    // Le dossier physique où le PHP doit enregistrer le fichier (il doit bien remonter d'un cran)
    $uploadFileDir = '../uploads_diplomes/';
    if (!is_dir($uploadFileDir)) mkdir($uploadFileDir, 0755, true);
    
    if (move_uploaded_file($fileTmpPath, $uploadFileDir . $newFileName)) {
        // CORRECTION ICI : On sauvegarde dans la DB le chemin PROPRE sans le "../"
        $document_url = 'uploads_diplomes/' . $newFileName;
    }
}

if ($id_user && $type_certif) {
    try {
        $stmt = $pdo->prepare("INSERT INTO Demande_Certification (id_user, type_certif, document_url, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_user, $type_certif, $document_url, $message]);
        
        // NOTIFICATION GÉNÉRALE AUX ADMINS
        $stmtAdmins = $pdo->query("SELECT id_user FROM Utilisateur WHERE role = 'admin'");
        $admins = $stmtAdmins->fetchAll(PDO::FETCH_COLUMN);

        if (count($admins) > 0) {
            $insertNotif = $pdo->prepare("INSERT INTO Notification (id_user, id_acteur, type_notif) VALUES (?, ?, 'certification')");
            foreach ($admins as $admin_id) {
                $insertNotif->execute([$admin_id, $id_user]);
            }
        }
        
        echo json_encode(["success" => true]);
    } catch(PDOException $e) { 
        echo json_encode(["success" => false, "message" => $e->getMessage()]); 
    }
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes."]);
}
?>