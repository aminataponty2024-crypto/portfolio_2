<?php
function champ_requis($valeur) {
    return !empty(trim($valeur));
}

function nettoyer($valeur) {
    return htmlspecialchars(trim($valeur));
}

?>

<?php

// Enregistrer une visite
function enregistrer_visite(?PDO $pdo, string $page): void {
    if (!$pdo) return; // Si la BDD n'est pas connectée, on ignore l'enregistrement

    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'];
    $ip = explode(',', $ip)[0]; // Prendre la première IP en cas de proxy
    $ip = trim($ip);

    try {
        $stmt = $pdo->prepare("INSERT INTO visites (adresse_ip, page) VALUES (?, ?)");
        $stmt->execute([$ip, $page]);
    } catch (PDOException $e) {
        error_log("Erreur enregistrement visite: " . $e->getMessage());
    }
}

// Générer un jeton CSRF
function generer_csrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Vérifier le jeton CSRF
function verifier_csrf(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Échapper pour l'affichage HTML
function h(string $valeur): string {
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}

// Vérifier si l'admin est connecté
function verifier_connexion_admin(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: /admin/connexion.php');
        exit;
    }
}