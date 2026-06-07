<?php
session_start();
require_once '../../config/connexion.php';
require_once '../../fonctions.php';
verifier_connexion_admin();

$projets = $pdo->query("SELECT * FROM projets ORDER BY date_creation DESC")->fetchAll();
$csrf    = generer_csrf();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Projets</title></head>
<body>
    <h1>Gestion des projets</h1>
    <a href="creer.php">+ Nouveau projet</a>

    <table border="1">
        <tr><th>Titre</th><th>Technologies</th><th>Date</th><th>Actions</th></tr>
        <?php foreach ($projets as $p): ?>
        <tr>
            <td><?= h($p['titre']) ?></td>
            <td><?= h($p['technologies']) ?></td>
            <td><?= h($p['date_creation']) ?></td>
            <td>
                <a href="modifier.php?id=<?= $p['id'] ?>">Modifier</a>

                <form method="POST" action="supprimer.php" style="display:inline"
                      onsubmit="return confirm('Supprimer ce projet ?')">
                    <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>