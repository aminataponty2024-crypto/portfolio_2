<?php
session_start();
require_once '../../config/connexion.php';
require_once '../../fonctions.php';
verifier_connexion_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifier_csrf($_POST['csrf_token'] ?? '')) {
    die("Requête invalide.");
}

$id = (int)($_POST['id'] ?? 0);

// Un admin ne peut pas supprimer son propre compte
if ($id === $_SESSION['admin_id']) {
    die("Vous ne pouvez pas supprimer votre propre compte.");
}

$stmt = $pdo->prepare("DELETE FROM administrateurs WHERE id = ?");
$stmt->execute([$id]);

header('Location: index.php');
exit;