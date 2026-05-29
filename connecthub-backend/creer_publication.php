<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

$contenu = isset($_POST['contenu']) ? htmlspecialchars(strip_tags($_POST['contenu'])) : '';
$id_user = isset($_POST['id_user']) ? intval($_POST['id_user']) : 0;

if (!$id_user) { echo json_encode(["success" => false, "message" => "Utilisateur non identifié."]); exit; }

$stmtUser = $pdo->prepare("SELECT role, est_premium FROM Utilisateur WHERE id_user = ?");
$stmtUser->execute([$id_user]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);
$estPremium = ($user && (strpos(strtolower($user['role']), 'admin') !== false || $user['est_premium'] == 1));

$maxImages = $estPremium ? 15 : 5;
$maxFichiers = $estPremium ? 5 : 2;

$imagesRecues = isset($_FILES['images']) ? count($_FILES['images']['name']) : 0;
$fichiersRecus = isset($_FILES['fichiers']) ? count($_FILES['fichiers']['name']) : 0;

if ($imagesRecues > $maxImages) { echo json_encode(["success" => false, "message" => "Limite d'images dépassée."]); exit; }
if ($fichiersRecus > $maxFichiers) { echo json_encode(["success" => false, "message" => "Limite de fichiers dépassée."]); exit; }
if (empty($contenu) && $imagesRecues == 0 && $fichiersRecus == 0) { echo json_encode(["success" => false, "message" => "Message vide."]); exit; }

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO Publication (contenu, date_publication, id_user) VALUES (?, NOW(), ?)");
    $stmt->execute([$contenu, $id_user]);
    $id_post = $pdo->lastInsertId();

    // CORRECTION : On remonte d'un dossier (../) pour aller dans C:\wamp64\www\ConnectHub\uploads
    $uploadFileDir = '../uploads/';
    if (!is_dir($uploadFileDir)) mkdir($uploadFileDir, 0755, true);

    function uploaderMultiples($files, $type_media, $id_post, $pdo, $uploadFileDir) {
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] == UPLOAD_ERR_OK) {
                $tmpPath = $files['tmp_name'][$i];
                $originalName = $files['name'][$i];
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $newName = md5(time() . $originalName . $i) . '.' . $ext;
                
                // On sauvegarde le fichier physiquement dans ../uploads/
                if (move_uploaded_file($tmpPath, $uploadFileDir . $newName)) {
                    // On garde juste "uploads/nom.jpg" en base de données
                    $url = 'uploads/' . $newName;
                    $stmtMedia = $pdo->prepare("INSERT INTO Media_Publication (id_post, url_fichier, nom_fichier, type_media) VALUES (?, ?, ?, ?)");
                    $stmtMedia->execute([$id_post, $url, $originalName, $type_media]);
                }
            }
        }
    }

    if ($imagesRecues > 0) uploaderMultiples($_FILES['images'], 'image', $id_post, $pdo, $uploadFileDir);
    if ($fichiersRecus > 0) uploaderMultiples($_FILES['fichiers'], 'document', $id_post, $pdo, $uploadFileDir);

    $pdo->commit();
    echo json_encode(["success" => true]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(["success" => false, "message" => "Erreur : " . $e->getMessage()]);
}
?>