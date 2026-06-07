<?php
session_start();
require_once '../config/connexion.php';
require_once '../fonctions.php';
verifier_connexion_admin();

// Statistiques
$nb_projets   = $pdo->query("SELECT COUNT(*) FROM projets")->fetchColumn();
$nb_messages  = $pdo->query("SELECT COUNT(*) FROM messages_contact WHERE lu = 0")->fetchColumn();
$nb_demandes  = $pdo->query("SELECT COUNT(*) FROM demandes_projet WHERE lu = 0")->fetchColumn();
$dernieres_visites  = $pdo->query("SELECT * FROM visites ORDER BY date_visite DESC LIMIT 5")->fetchAll();
$dernieres_demandes = $pdo->query("SELECT * FROM demandes_projet ORDER BY date_demande DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Dashboard</title></head>
<body>
    <h1>Bonjour, <?= h($_SESSION['admin_prenom']) ?> !</h1>
    <a href="deconnexion.php">Se déconnecter</a>

    <ul>
        <li>Projets publiés : <strong><?= $nb_projets ?></strong></li>
        <li>Messages non lus : <strong><?= $nb_messages ?></strong></li>
        <li>Demandes non lues : <strong><?= $nb_demandes ?></strong></li>
    </ul>

    <h2>5 dernières visites</h2>
    <table border="1">
        <tr><th>IP</th><th>Page</th><th>Date</th></tr>
        <?php foreach ($dernieres_visites as $v): ?>
        <tr>
            <td><?= h($v['adresse_ip']) ?></td>
            <td><?= h($v['page']) ?></td>
            <td><?= h($v['date_visite']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>5 dernières demandes</h2>
    <table border="1">
        <tr><th>Nom</th><th>Type projet</th><th>Date</th></tr>
        <?php foreach ($dernieres_demandes as $d): ?>
        <tr>
            <td><?= h($d['nom']) ?></td>
            <td><?= h($d['type_projet']) ?></td>
            <td><?= h($d['date_demande']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>