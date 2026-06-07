<?php
session_start();
require_once '../../config/connexion.php';
require_once '../../fonctions.php';
verifier_connexion_admin();

$erreurs = [];
$csrf    = generer_csrf();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        die("Requête invalide.");
    }

    $titre        = trim($_POST['titre'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');
    $lien         = trim($_POST['lien'] ?? '') ?: null;
    $image_nom    = null;

    if (!$titre)        $erreurs[] = "Le titre est obligatoire.";
    if (!$description)  $erreurs[] = "La description est obligatoire.";
    if (!$technologies) $erreurs[] = "Les technologies sont obligatoires.";

    // Upload image
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $extensions_ok = ['jpg','jpeg','png','webp','gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $extensions_ok)) {
            $erreurs[] = "Format d'image non autorisé.";
        } else {
            $image_nom = uniqid('projet_', true) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], '../../images/projets/' . $image_nom);
        }
    }

    if (empty($erreurs)) {
        $stmt = $pdo->prepare("INSERT INTO projets (titre, description, technologies, image, lien)
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$titre, $description, $technologies, $image_nom, $lien]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Créer un projet</title></head>
<body>
    <h1>Créer un projet</h1>

    <?php foreach ($erreurs as $e): ?>
        <p style="color:red;"><?= h($e) ?></p>
    <?php endforeach; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">

        <label>Titre : <input type="text" name="titre" required></label><br>
        <label>Description : <textarea name="description" required></textarea></label><br>
        <label>Technologies : <input type="text" name="technologies" required></label><br>
        <label>Lien : <input type="url" name="lien"></label><br>
        <label>Image : <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif"></label><br>

        <button type="submit">Créer</button>
    </form>
</body>
</html>