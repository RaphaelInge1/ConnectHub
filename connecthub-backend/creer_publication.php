<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db_config.php';

$contenu = isset($_POST['contenu']) ? htmlspecialchars(strip_tags($_POST['contenu'])) : '';
$id_user = isset($_POST['id_user']) ? intval($_POST['id_user']) : 0;

$url_fichier = null;
$type_media = null;

if (!empty($_FILES['media']) && $_FILES['media']['error'] == UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['media']['tmp_name'];
    $fileName = $_FILES['media']['name'];
    $fileType = $_FILES['media']['type'];

    // Récupérer l'extension du fichier (ex: png, pdf)
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));

    // Sécuriser le nom du fichier pour éviter les doublons ou caractères spéciaux
    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;

    // Définir le dossier où stocker physiquement le fichier sur ton ordinateur/serveur
    $uploadFileDir = '../uploads/';
    
    // Si le dossier "uploads" n'existe pas, PHP le crée automatiquement
    if (!is_dir($uploadFileDir)) {
        mkdir($uploadFileDir, 0755, true);
    }
    
    $dest_path = $uploadFileDir . $newFileName;

    // Déplacement du fichier du dossier temporaire vers ton dossier cible
    if (move_uploaded_file($fileTmpPath, $dest_path)) {
        // C'est ce chemin texte qu'on va enregistrer dans MySQL
        $url_fichier = 'uploads/' . $newFileName;
        
        // Détection automatique du type de média pour remplir la BDD
        if (strpos($fileType, 'image') !== false) {
            $type_media = 'photo';
        } elseif (strpos($fileType, 'video') !== false) {
            $type_media = 'video';
        } else {
            $type_media = 'fichier';
        }
    } else {
        echo json_encode(["success" => false, "message" => "Erreur lors de l'enregistrement physique du fichier."]);
        exit;
    }
}

if (!empty($contenu) || !empty($url_fichier)) {
    try {
        $query = "INSERT INTO Publication (contenu, type_media, url_fichier, date_publication, id_user) 
                  VALUES (:contenu, :type_media, :url_fichier, NOW(), :id_user)";
        
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            'contenu' => $contenu,
            'type_media' => $type_media,
            'url_fichier' => $url_fichier,
            'id_user' => $id_user
        ]);

        if ($result) {
            echo json_encode(["success" => true, "message" => "Publication et média sauvegardés avec succès !"]);
        } else {
            echo json_encode(["success" => false, "message" => "Erreur lors de l'enregistrement en BDD."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur SQL : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Impossible de publier un message vide."]);
}

?>