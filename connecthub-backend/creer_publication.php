<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

// Si les fichiers sont trop lourds, $_POST et $_FILES seront vides ! On le détecte ici :
if (empty($_POST) && empty($_FILES) && isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > 0) {
    echo json_encode(["success" => false, "message" => "Fichiers trop lourds (Pensez à augmenter post_max_size dans WAMP)."]); 
    exit;
}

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

if ($imagesRecues > $maxImages) { echo json_encode(["success" => false, "message" => "Limite d'images/vidéos dépassée."]); exit; }
if ($fichiersRecus > $maxFichiers) { echo json_encode(["success" => false, "message" => "Limite de documents dépassée."]); exit; }
if (empty($contenu) && $imagesRecues == 0 && $fichiersRecus == 0) { echo json_encode(["success" => false, "message" => "Message vide."]); exit; }

try {
    $pdo->beginTransaction();

    $likes_actifs = isset($_POST['likes_actifs']) ? intval($_POST['likes_actifs']) : 1;
    $coms_actifs = isset($_POST['coms_actifs']) ? intval($_POST['coms_actifs']) : 1;
    $est_public = isset($_POST['est_public']) ? intval($_POST['est_public']) : 0;

    $stmt = $pdo->prepare("INSERT INTO Publication (contenu, date_publication, id_user, likes_actifs, coms_actifs, est_public) 
                               VALUES (:contenu, NOW(), :id_user, :likes_actifs, :coms_actifs, :est_public)");
    $stmt->execute([
        'contenu' => $contenu,
        'id_user' => $id_user,
        'likes_actifs' => $likes_actifs,
        'coms_actifs' => $coms_actifs,
        'est_public' => $est_public
    ]);
    $id_post = $pdo->lastInsertId();

    $uploadFileDir = '../uploads/';
    if (!is_dir($uploadFileDir)) mkdir($uploadFileDir, 0755, true);

    function uploaderMultiples($files, $type_media, $id_post, $pdo, $uploadFileDir, $extensions_autorisees) {
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] == UPLOAD_ERR_OK) {
                $tmpPath = $files['tmp_name'][$i];
                $originalName = $files['name'][$i];
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                
                // VÉRIFICATION STRICTE DE L'EXTENSION
                if (in_array($ext, $extensions_autorisees)) {
                    $newName = md5(time() . $originalName . $i) . '.' . $ext;
                    if (move_uploaded_file($tmpPath, $uploadFileDir . $newName)) {
                        $url = 'uploads/' . $newName;
                        
                        // On affine le type pour que React affiche bien des balises <video> ou <audio> si besoin
                        $type_final = $type_media;
                        if ($ext === 'mp4') $type_final = 'video';
                        if ($ext === 'mp3') $type_final = 'audio';

                        $stmtMedia = $pdo->prepare("INSERT INTO Media_Publication (id_post, url_fichier, nom_fichier, type_media) VALUES (?, ?, ?, ?)");
                        $stmtMedia->execute([$id_post, $url, $originalName, $type_final]);
                    }
                }
            }
        }
    }

    // LISTES NOIRES / BLANCHES DES EXTENSIONS
    $extImagesVideos = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'mp4', 'mp3'];
    $extDocuments = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt'];

    if ($imagesRecues > 0) uploaderMultiples($_FILES['images'], 'image', $id_post, $pdo, $uploadFileDir, $extImagesVideos);
    if ($fichiersRecus > 0) uploaderMultiples($_FILES['fichiers'], 'document', $id_post, $pdo, $uploadFileDir, $extDocuments);

    $pdo->commit();
    echo json_encode(["success" => true]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(["success" => false, "message" => "Erreur : " . $e->getMessage()]);
}
?>
