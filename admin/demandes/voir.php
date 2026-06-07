<?php
session_start();
require_once '../../config/connexion.php';
require_once '../../fonctions.php';
verifier_connexion_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM demandes_projet WHERE id = ?");
$stmt->execute([$id]);
$demande = $stmt->fetch();

if (!$demande) { die("Demande introuvable."); }

// Marquer comme lue
$pdo->prepare("UPDATE demandes_projet SET lu = 1 WHERE id = ?")->execute([$id]);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Demande de projet</title></head>
<body>
    <h1>Demande de <?= h($demande['nom']) ?></h1>

    <p><strong>Email :</strong> <?= h($demande['email']) ?></p>
    <p><strong>Type de projet :</strong> <?= h($demande['type_projet']) ?></p>
    <p><strong>Budget :</strong> <?= $demande['budget'] ? h($demande['budget']) : 'Non précisé' ?></p>
    <p><strong>Date :</strong> <?= h($demande['date_demande']) ?></p>
    <p><strong>Description :</strong><br><?= nl2br(h($demande['description'])) ?></p>

    <a href="index.php">← Retour aux demandes</a>
</body>
</html>