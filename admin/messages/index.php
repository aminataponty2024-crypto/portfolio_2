<?php
session_start();
require_once '../../config/connexion.php';
require_once '../../fonctions.php';
verifier_connexion_admin();

$messages = $pdo->query("SELECT * FROM messages_contact ORDER BY date_envoi DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Messages</title></head>
<body>
    <h1>Messages de contact</h1>
    <table border="1">
        <tr><th>Nom</th><th>Email</th><th>Date</th><th>Lu</th><th>Action</th></tr>
        <?php foreach ($messages as $m): ?>
        <tr style="<?= $m['lu'] ? '' : 'font-weight:bold' ?>">
            <td><?= h($m['nom']) ?></td>
            <td><?= h($m['email']) ?></td>
            <td><?= h($m['date_envoi']) ?></td>
            <td><?= $m['lu'] ? 'Oui' : 'Non' ?></td>
            <td><a href="voir.php?id=<?= $m['id'] ?>">Voir</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>