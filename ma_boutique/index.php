<?php
    require_once './auth_system/config/config.php';
    require_once './auth_system/includes/functions.php';

    // Vérifier si l'utilisateur est connecté
    $isLoggedIn = isLoggedIn();
    $user = null;

    if ($isLoggedIn) {
        $user = getCurrentUser();
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
    <div class="container">
        <div class="home-page">
            <header class="home-header">
                <h1><?php echo SITE_NAME; ?></h1>
                <nav>
                    <?php if ($isLoggedIn): ?>
                        
                        <a href="./auth_system/logout.php" class="btn-logout">Déconnexion</a>
                    <?php else: ?>
                        <a href="./auth_system/login.php">Connexion</a>
                        <a href="./auth_system/register.php">Inscription</a>
                    <?php endif; ?>
                </nav>
            </header>
            
            <div class="hero-section">
                <?php if ($isLoggedIn): ?>
                    <h2>Bienvenue, <?php echo htmlspecialchars($user['username']); ?>!</h2>
                    <p>Vous êtes connecté à votre compte.</p>
                    <div class="hero-actions">
                        <a href="dashboard.php" class="btn btn-primary">Accéder au tableau de bord</a>
                        <a href="./auth_system/logout.php" class="btn btn-secondary">Se déconnecter</a>
                    </div>
                <?php else: ?>
                    <h2>Bienvenue sur notre plateforme</h2>
                    <p>Système d'authentification sécurisé avec PHP</p>
                    <div class="hero-actions">
                        <a href="./auth_system/register.php" class="btn btn-primary">Créer un compte</a>
                        <a href="./auth_system/login.php" class="btn btn-secondary">Se connecter</a>
                    </div>
                <?php endif; ?>
            </div>
            
            
            <footer class="home-footer">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. Tous droits réservés.</p>
            </footer>
        </div>
    </div>
</body>
</html>
