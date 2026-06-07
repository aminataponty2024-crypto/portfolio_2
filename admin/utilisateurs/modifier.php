<?php
session_start();
require_once '../../config/connexion.php';
require_once '../../fonctions.php';
verifier_connexion_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM administrateurs WHERE id = ?");
$stmt->execute([$id]);
$admin = $stmt->fetch();

if (!$admin) { die("Administrateur introuvable."); }

$erreurs = [];
$csrf    = generer_csrf();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) { die("Requête invalide."); }

    $prenom = trim($_POST['prenom'] ?? '');
    $nom    = trim($_POST['nom'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $mdp    = $_POST['mot_de_passe'] ?? '';

    if (!$prenom) $erreurs[] = "Le prénom est obligatoire.";
    if (!$nom)    $erreurs[] = "Le nom est obligatoire.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = "Email invalide.";

    if (empty($erreurs)) {
        // Si mot de passe laissé vide → on garde l'ancien hash
        if ($mdp !== '') {
            if (strlen($mdp) < 8) {
                $erreurs[] = "Le mot de passe doit faire au moins 8 caractères.";
            } else {
                $nouveau_hash = password_hash($mdp, PASSWORD_BCRYPT);
            }
        }

        if (empty($erreurs)) {
            if (isset($nouveau_hash)) {
                $stmt = $pdo->prepare("UPDATE administrateurs SET prenom=?, nom=?, email=?, mot_de_passe=? WHERE id=?");
                $stmt->execute([$prenom, $nom, $email, $nouveau_hash, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE administrateurs SET prenom=?, nom=?, email=? WHERE id=?");
                $stmt->execute([$prenom, $nom, $email, $id]);
            }
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier l'administrateur</title></head>
<body>
    <h1>Modifier l'administrateur</h1>

    <?php foreach ($erreurs as $e): ?>
        <p style="color:red;"><?= h($e) ?></p>
    <?php endforeach; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">

        <label>Prénom :
            <input type="text" name="prenom" value="<?= h($admin['prenom']) ?>" required>
        </label><br>

        <label>Nom :
            <input type="text" name="nom" value="<?= h($admin['nom']) ?>" required>
        </label><br>

        <label>Email :
            <input type="email" name="email" value="<?= h($admin['email']) ?>" required>
        </label><br>

        <label>Nouveau mot de passe :
            <input type="password" name="mot_de_passe" minlength="8">
        </label>
        <small>(Laisser vide pour conserver l'actuel)</small><br><br>

        <button type="submit">Enregistrer</button>
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>