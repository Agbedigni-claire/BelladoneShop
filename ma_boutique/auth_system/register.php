<?php
    include_once 'config/config.php';
    include_once 'includes/functions.php';

    // Si déjà connecté, rediriger vers le dashboard
    if (isLoggedIn()) {
        header("Location: ../dashboard.php");
        exit();
    }

    $errors = [];
    $success = false;

    // Traitement du formulaire d'inscription
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = sanitizeInput($_POST['username'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validation
        if (empty($username)) {
            $errors[] = "Le nom d'utilisateur est requis.";
        } elseif (!validateUsername($username)) {
            $errors[] = "Le nom d'utilisateur doit contenir entre 3 et 50 caractères (lettres, chiffres et underscore uniquement).";
        }

        if (empty($email)) {
            $errors[] = "L'email est requis.";
        } elseif (!validateEmail($email)) {
            $errors[] = "L'email n'est pas valide.";
        }

        if (empty($password)) {
            $errors[] = "Le mot de passe est requis.";
        } elseif (!validatePassword($password)) {
            $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
        }

        if ($password !== $confirm_password) {
            $errors[] = "Les mots de passe ne correspondent pas.";
        }

        // Si pas d'erreurs, vérifier si l'utilisateur existe déjà
        if (empty($errors)) {
            try {
                $conn = getDBConnection();

                // Vérifier si le nom d'utilisateur existe
                $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
                $stmt->execute([$username]);
                if ($stmt->fetch()) {
                    $errors[] = "Ce nom d'utilisateur est déjà utilisé.";
                }

                // Vérifier si l'email existe
                $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $errors[] = "Cet email est déjà utilisé.";
                }

                // Si toujours pas d'erreurs, créer l'utilisateur
                if (empty($errors)) {
                    $hashedPassword = hashPassword($password);
                    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                    $stmt->execute([$username, $email, $hashedPassword]);

                    $success = true;
                    header("Location: login.php");
                }
            } catch(PDOException $e) {
                $errors[] = "Erreur lors de l'inscription: " . $e->getMessage();
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-box">
            <h1>Inscription</h1>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    Inscription réussie! <a href="login.php">Cliquez ici pour vous connecter</a>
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
            
            <?php if (!$success): ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Nom d'utilisateur:</label>
                    <input type="text" id="username" name="username" 
                           value="<?php echo htmlspecialchars($username ?? ''); ?>" 
                           required>
                    <small>3-50 caractères, lettres, chiffres et underscore uniquement</small>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" 
                           value="<?php echo htmlspecialchars($email ?? ''); ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe:</label>
                    <input type="password" id="password" name="password" required>
                    <small>Au moins 6 caractères</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirmer le mot de passe:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">S'inscrire</button>
            </form>
            
            <p class="text-center">
                Vous avez déjà un compte? <a href="login.php">Connectez-vous ici</a>
            </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
