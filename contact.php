<?php
session_start(); // ← AJOUT
require __DIR__ . '/fonctions.php';
require __DIR__ . '/config/connexion.php'; // ← AJOUT

// Enregistrer la visite
enregistrer_visite($pdo, 'contact.php'); // ← AJOUT

// ── Formulaire message simple 
$erreurs = [];
$succes  = false;
$nom     = '';
$email   = '';
$objet   = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['lancer_projet'])) {
    $nom     = nettoyer($_POST['nom']     ?? '');
    $email   = nettoyer($_POST['email']   ?? '');
    $objet   = nettoyer($_POST['objet']   ?? '');
    $message = nettoyer($_POST['message'] ?? '');

    if (!champ_requis($nom))                        $erreurs[] = 'Le nom est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = 'Email invalide.';
    if (!champ_requis($message))                    $erreurs[] = 'Le message est vide.';

    if (empty($erreurs)) {
        // ← AJOUT : sauvegarder en base de données
        if ($pdo) {
            try {
                $stmt = $pdo->prepare("INSERT INTO messages_contact (nom, email, message) VALUES (?, ?, ?)");
                $stmt->execute([$nom, $email, $message]);
                $succes = true;
            } catch (PDOException $e) {
                $erreurs[] = 'Erreur serveur : impossible de sauvegarder le message.';
            }
        } else {
            $erreurs[] = 'Erreur serveur : base de données indisponible. Veuillez vérifier config/connexion.php.';
        }
    }
}

// ── Formulaire demande de projet 
$erreurs_projet = [];
$succes_projet  = false;
$demande        = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lancer_projet'])) {
    $demande = [
        'nom'         => nettoyer($_POST['nom_projet']  ?? ''),
        'type_projet' => nettoyer($_POST['type_projet'] ?? ''),
        'budget'      => nettoyer($_POST['budget']      ?? ''),
        'description' => nettoyer($_POST['description'] ?? ''),
    ];

    if (!champ_requis($demande['nom']))         $erreurs_projet[] = 'Le nom est obligatoire.';
    if (!champ_requis($demande['type_projet'])) $erreurs_projet[] = 'Le type de projet est obligatoire.';
    if (!champ_requis($demande['description'])) $erreurs_projet[] = 'Les détails sont obligatoires.';

    if (empty($erreurs_projet)) {
        // ← AJOUT : sauvegarder en base de données
        if ($pdo) {
            try {
                $budget = !empty($demande['budget']) ? $demande['budget'] : null;
                $stmt = $pdo->prepare("INSERT INTO demandes_projet (nom, email, type_projet, description, budget) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$demande['nom'], '', $demande['type_projet'], $demande['description'], $budget]);
                $succes_projet = true;
            } catch (PDOException $e) {
                $erreurs_projet[] = 'Erreur serveur : impossible de sauvegarder la demande.';
            }
        } else {
            $erreurs_projet[] = 'Erreur serveur : base de données indisponible. Veuillez vérifier config/connexion.php.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Aminata Ndiaye</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require __DIR__ . '/composants/navigation.php'; ?>

<a href="index.php" class="back-link">
    <i class="fas fa-arrow-left"></i>
</a>

<header class="header-section">
    <span class="badge">Contact</span>
    <h1>Parlons de votre projet</h1>
    <p class="subtitle">Choisissez l'option qui vous convient le mieux pour me contacter.</p>
    <?php if (!$pdo): ?>
        <div style="background: #ff4d4d; color: white; padding: 10px; border-radius: 5px; margin-top: 15px; display: inline-block;">
            <i class="fas fa-exclamation-triangle"></i> La connexion à la base de données a échoué. Pensez à mettre à jour les accès dans <code>config/connexion.php</code> !
        </div>
    <?php endif; ?>
</header>

<div class="quick-contact">
    <a href="https://wa.me/221707970894" class="info-pill" target="_blank">
        <i class="fab fa-whatsapp"></i> 70 797 08 94
    </a>
    <a href="mailto:aminataponty2024@gmail.com" class="info-pill">
        <i class="far fa-envelope"></i> aminataponty2024@gmail.com
    </a>
</div>

<main class="forms-container">

    <!-- FORMULAIRE 1 : DEMANDE DE PROJET -->
    <section class="contact-box">
        <div class="box-header">
            <h2>🚀 Demande de Projet</h2>
            <p>Vous avez une idée en tête ? Décrivez-la brièvement pour que nous puissions en discuter.</p>
        </div>

        <?php if ($succes_projet): ?>
            <p style="color:green;">✅ Demande envoyée ! Récap : <?= htmlspecialchars($demande['nom']) ?> — <?= htmlspecialchars($demande['type_projet']) ?></p>
        <?php endif; ?>

        <?php foreach ($erreurs_projet as $e): ?>
            <p style="color:red;"><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>

        <form method="POST" action="contact.php">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="nom_projet" placeholder="Nom ou Entreprise" value="<?= htmlspecialchars($demande['nom'] ?? '') ?>" required>
            </div>
            <div class="input-group">
                <i class="fas fa-tasks"></i>
                <select name="type_projet" required style="color: #8b949e;">
                    <option value="" disabled <?= empty($demande['type_projet']) ? 'selected' : '' ?>>Type de projet</option>
                    <option value="web"   <?= ($demande['type_projet'] ?? '') === 'web'   ? 'selected' : '' ?>>Développement Web</option>
                    <option value="iot"   <?= ($demande['type_projet'] ?? '') === 'iot'   ? 'selected' : '' ?>>Système IoT / Arduino</option>
                    <option value="cyber" <?= ($demande['type_projet'] ?? '') === 'cyber' ? 'selected' : '' ?>>Audit Cybersécurité</option>
                    <option value="other" <?= ($demande['type_projet'] ?? '') === 'other' ? 'selected' : '' ?>>Autre service</option>
                </select>
            </div>
            <div class="input-group">
                <i class="fas fa-wallet"></i>
                <input type="text" name="budget" placeholder="Budget approximatif (optionnel)" value="<?= htmlspecialchars($demande['budget'] ?? '') ?>">
            </div>
            <div class="input-group textarea-group">
                <i class="fas fa-lightbulb"></i>
                <textarea name="description" rows="5" placeholder="Détails de votre besoin..."><?= htmlspecialchars($demande['description'] ?? '') ?></textarea>
            </div>
            <button type="submit" name="lancer_projet" class="btn-submit">
                Lancer le projet <i class="fas fa-rocket"></i>
            </button>
        </form>
    </section>

    <!-- FORMULAIRE 2 : MESSAGE SIMPLE -->
    <section class="contact-box">
        <div class="box-header">
            <h2>💬 Envoyer un message</h2>
            <p>Pour une question simple, une salutation ou une demande d'information générale.</p>
        </div>

        <?php if ($succes): ?>
            <p style="color:green;">✅ Message envoyé avec succès !</p>
        <?php endif; ?>

        <?php if (!empty($erreurs)): ?>
            <ul style="color:red;">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= htmlspecialchars($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST" action="contact.php">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="nom" placeholder="Votre nom" value="<?= htmlspecialchars($nom) ?>" required>
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Votre email" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="input-group">
                <i class="fas fa-pen"></i>
                <input type="text" name="objet" placeholder="Objet" value="<?= htmlspecialchars($objet) ?>">
            </div>
            <div class="input-group textarea-group">
                <i class="fas fa-comment-dots"></i>
                <textarea name="message" rows="5" placeholder="Votre message..."><?= htmlspecialchars($message) ?></textarea>
            </div>
            <button type="submit" class="btn-submit">
                Envoyer <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </section>

</main>

<?php require __DIR__ . '/composants/pied-de-page.php'; ?>

</body>
</html>



