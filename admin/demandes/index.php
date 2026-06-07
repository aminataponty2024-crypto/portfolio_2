<?php
session_start();
require_once '../../config/connexion.php';
require_once '../../fonctions.php';
verifier_connexion_admin();

$demandes = $pdo->query("SELECT * FROM demandes_projet ORDER BY date_demande DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Demandes de projet</title></head>
<body>
    <h1>Demandes de projet</h1>

    <table border="1">
        <tr><th>Nom</th><th>Email</th><th>Type projet</th><th>Date</th><th>Lu</th><th>Action</th></tr>
        <?php foreach ($demandes as $d): ?>
        <tr style="<?= $d['lu'] ? '' : 'font-weight:bold' ?>">
            <td><?= h($d['nom']) ?></td>
            <td><?= h($d['email']) ?></td>
            <td><?= h($d['type_projet']) ?></td>
            <td><?= h($d['date_demande']) ?></td>
            <td><?= $d['lu'] ? 'Oui' : 'Non' ?></td>
            <td><a href="voir.php?id=<?= $d['id'] ?>">Voir</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a href="../dashboard.php">← Retour au dashboard</a>
</body>
</html>