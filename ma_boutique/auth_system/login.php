<?php
    require_once 'config/config.php';
    require_once 'includes/functions.php';

    // Si déjà connecté, rediriger vers le dashboard
    if (isLoggedIn()) {
        header("Location: ../dashboard.php");
        exit();
    }

    $errors = [];
    $username = '';

    // Traitement du formulaire de connexion
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation
        if (empty($username)) {
            $errors[] = "Le nom d'utilisateur est requis.";
        }

        if (empty($password)) {
            $errors[] = "Le mot de passe est requis.";
        }

        // Si pas d'erreurs, vérifier les identifiants
        if (empty($errors)) {
            try {
                $objet_connexion = new Database();
                $conn = $objet_connexion->getDBConnection();
                $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? OR email = ?");
                $stmt->execute([$username, $username]);
                $user = $stmt->fetch();

                if ($user && verifyPassword($password, $user['password'])) {
                    // Connexion réussie
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['LAST_ACTIVITY'] = time();

                    // Mettre à jour la dernière connexion
                    updateLastLogin($user['id']);

                    // Rediriger vers le dashboard
                    header("Location: ../dashboard.php");
                    exit();
                } else {
                    $errors[] = "Nom d'utilisateur ou mot de passe incorrect.";
                }
            } catch(PDOException $e) {
                $errors[] = "Erreur lors de la connexion: " . $e->getMessage();
            }
        }
    }

    // Vérifier si timeout de session
    $timeout_message = '';
    if (isset($_GET['timeout']) && $_GET['timeout'] == 1) {
        $timeout_message = "Votre session a expiré. Veuillez vous reconnecter.";
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-box">
            <h1>Connexion</h1>
            
            <?php displayFlashMessage(); ?>
            
            <?php if ($timeout_message): ?>
                <div class="alert alert-warning">
                    <?php echo htmlspecialchars($timeout_message); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Nom d'utilisateur ou Email:</label>
                    <input type="text" id="username" name="username" 
                           value="<?php echo htmlspecialchars($username); ?>" 
                           required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Se connecter</button>
            </form>
            
            <p class="text-center">
                Pas encore de compte? <a href="register.php">Inscrivez-vous ici</a>
            </p>
        </div>
    </div>
</body>
</html>
