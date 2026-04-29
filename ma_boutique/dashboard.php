<?php
    require_once './auth_system/config/config.php';
    require_once './auth_system/includes/functions.php';
    

    // Vérifier si l'utilisateur est connecté
    requireLogin();

    // Récupérer les informations de l'utilisateur
    $user = getCurrentUser();

    if (!$user) {
        session_destroy();
        header("Location: auth_system/login.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <header class="dashboard-header">
                <h1>Tableau de bord</h1>
                <nav>
                    <a href="dashboard.php" class="btn-primary">Accueil</a>
                    <a href="PAGES/GestionProduit/listeProduit.php" class="btn-primary" >Produits</a>
                    <a href="PAGES/GestionCategorie/listeCat.php"class="btn-primary" >Catégories</a>
                    <a href="PAGES/GestionInventaire_stock/inventaire/listeProduit"class="btn-primary">Inventaire</a>
                    <a href="./auth_system/logout.php" class="btn-primary"class="btn-primary">Déconnexion</a>
                </nav>
            </header>
                
            <?php displayFlashMessage(); ?>
            
            <div class="welcome-section">
                <h2>Bienvenue, <?php echo htmlspecialchars($user['username']); ?>!</h2>
                <p>Vous êtes connecté avec succès à votre compte.</p>
            </div>
            
            
        </div>
    </div>
</body>
</html>
