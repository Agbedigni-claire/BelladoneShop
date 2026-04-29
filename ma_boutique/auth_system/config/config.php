<?php
    // Démarrer la session
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Configuration générale
    define('SITE_NAME', 'Système d\'Authentification');
    define('BASE_URL', 'http://localhost/');

    // Durée de session (30 minutes)
    define('SESSION_TIMEOUT', 1800);

    // Vérifier le timeout de session
    if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > SESSION_TIMEOUT)) {
        session_unset();
        session_destroy();
        header("Location: login.php?timeout=1");
        exit();
    }
    $_SESSION['LAST_ACTIVITY'] = time();

    // Inclure la connexion à la base de données
    require_once __DIR__ . '/database.php';
?>
