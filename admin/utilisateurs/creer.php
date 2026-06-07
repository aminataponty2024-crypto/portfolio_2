<?php
session_start();
require_once '../../config/connexion.php';
require_once '../../fonctions.php';
verifier_connexion_admin();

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
    if (strlen($mdp) < 8) $erreurs[] = "Le mot de passe doit faire au moins 8 caractères.";

    if (empty($erreurs)) {
        $hash = password_hash($mdp, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO administrateurs (prenom, nom, email, mot_de_passe) VALUES (?,?,?,?)");
        $stmt->execute([$prenom, $nom, $email, $hash]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Créer un administrateur</title></head>
<body>
    <h1>Créer un administrateur</h1>

    <?php foreach ($erreurs as $e): ?>
        <p style="color:red;"><?= h($e) ?></p>
    <?php endforeach; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
        <label>Prénom : <input type="text" name="prenom" required></label><br>
        <label>Nom : <input type="text" name="nom" required></label><br>
        <label>Email : <input type="email" name="email" required></label><br>
        <label>Mot de passe : <input type="password" name="mot_de_passe" required minlength="8"></label><br>
        <button type="submit">Créer</button>
    </form>
</body>
</html>