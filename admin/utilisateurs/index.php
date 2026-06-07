<?php
session_start();
require_once '../../config/connexion.php';
require_once '../../fonctions.php';
verifier_connexion_admin();

$admins = $pdo->query("SELECT id, prenom, nom, email, date_creation FROM administrateurs ORDER BY date_creation DESC")->fetchAll();
$csrf   = generer_csrf();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Administrateurs</title></head>
<body>
    <h1>Gestion des administrateurs</h1>
    <a href="creer.php">+ Nouvel administrateur</a>

    <table border="1">
        <tr><th>Prénom</th><th>Nom</th><th>Email</th><th>Créé le</th><th>Actions</th></tr>
        <?php foreach ($admins as $a): ?>
        <tr>
            <td><?= h($a['prenom']) ?></td>
            <td><?= h($a['nom']) ?></td>
            <td><?= h($a['email']) ?></td>
            <td><?= h($a['date_creation']) ?></td>
            <td>
                <a href="modifier.php?id=<?= $a['id'] ?>">Modifier</a>

                <?php if ($a['id'] !== $_SESSION['admin_id']): ?>
                <form method="POST" action="supprimer.php" style="display:inline"
                      onsubmit="return confirm('Supprimer cet administrateur ?')">
                    <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                    <button type="submit">Supprimer</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>