<?php
session_start();
require_once '../../config/connexion.php';
require_once '../../fonctions.php';
verifier_connexion_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM messages_contact WHERE id = ?");
$stmt->execute([$id]);
$msg = $stmt->fetch();
if (!$msg) { die("Message introuvable."); }

// Marquer comme lu
$pdo->prepare("UPDATE messages_contact SET lu = 1 WHERE id = ?")->execute([$id]);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Message</title></head>
<body>
    <h1>Message de <?= h($msg['nom']) ?></h1>
    <p><strong>Email :</strong> <?= h($msg['email']) ?></p>
    <p><strong>Date :</strong> <?= h($msg['date_envoi']) ?></p>
    <p><strong>Message :</strong><br><?= nl2br(h($msg['message'])) ?></p>
    <a href="index.php">← Retour</a>
</body>
</html>