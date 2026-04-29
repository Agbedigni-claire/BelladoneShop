<?php

    include_once (__DIR__ . '../../config/database.php');
    // Fonction pour vérifier si l'utilisateur est connecté
    function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    // Fonction pour rediriger vers la page de connexion si non connecté
    function requireLogin() {
        if (!isLoggedIn()) {
            header("Location: ../login.php");
            exit();
        }
    }

    // Fonction pour nettoyer les données d'entrée
    function sanitizeInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }

    // Fonction pour valider l'email
    function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    // Fonction pour valider le nom d'utilisateur
    function validateUsername($username) {
        // Longueur entre 3 et 50 caractères, lettres, chiffres et underscore uniquement
        return preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username);
    }

    // Fonction pour valider le mot de passe
    function validatePassword($password) {
        // Au moins 6 caractères
        return strlen($password) >= 6;
    }

    // Fonction pour hasher le mot de passe
    function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    // Fonction pour vérifier le mot de passe
    function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    // Fonction pour afficher les messages flash
    function displayFlashMessage() {
        if (isset($_SESSION['success_message'])) {
            echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
            unset($_SESSION['success_message']);
        }
        if (isset($_SESSION['error_message'])) {
            echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
            unset($_SESSION['error_message']);
        }
    }

    // Fonction pour définir un message flash
    function setFlashMessage($message, $type = 'success') {
        $_SESSION[$type . '_message'] = $message;
    }

    // Fonction pour obtenir les informations de l'utilisateur connecté
    function getCurrentUser() {
        if (!isLoggedIn()) {
            return null;
        }

        try {
            $objet_connexion = new Database();
            $conn = $objet_connexion->getDBConnection();
            $stmt = $conn->prepare("SELECT id, username, email, created_at, last_login FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            return null;
        }
    }

    // Fonction pour mettre à jour la dernière connexion
    function updateLastLogin($userId) {
    try {
        // 1. Créer l'objet Database
        $db = new Database();
        
        // 2. Appeler la méthode via l'objet
        $conn = $db->getDBConnection();
        
        $stmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$userId]);
    } catch(PDOException $e) {
        // Optionnel : logger l'erreur au lieu de l'ignorer totalement
        error_log($e->getMessage());
    }
}
    
?>
