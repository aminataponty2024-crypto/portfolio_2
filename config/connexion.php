<?php
define('DB_HOST', 'sql210.infinityfree.com'); // Hôte de la BDD InfinityFree
define('DB_NAME', 'if0_41931767_porfolio');   // Nom de la BDD InfinityFree
define('DB_USER', 'if0_41931767');            // Utilisateur de la BDD InfinityFree
define('DB_PASS', '1ohrD66Ap9gM');            // Mot de passe de la BDD InfinityFree
define('DB_CHARSET', 'utf8mb4');

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    error_log("Erreur de connexion BDD : " . $e->getMessage());
    $pdo = null; // On définit $pdo à null pour ne pas crasher la page
}