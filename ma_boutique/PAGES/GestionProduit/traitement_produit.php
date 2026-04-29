<?php
    include_once ('../../auth_system/config/database.php');
    include_once ('classes_produit.php');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = trim($_POST['nom']);
        $description = trim($_POST['description']);
        $prix = floatval($_POST['prix']);
        $quantite = intval($_POST['quantite']);
        $categorie_id = intval($_POST['id_categorie']);

        
        if (empty($nom) || empty($description) || $prix <= 0 || $quantite < 0 || empty($categorie_id)) {
            header("Location: ajouterProduit.php?success=0&message=Champs_invalides");
            exit();
        }
        
        try {
            $db = new Database();
            $conn = $db->getDBConnection();
            
            
            $produit = new Produits($conn, $nom, $description, $prix, $quantite, $categorie_id);
            
            if ($produit->ajouterproduit()) {
                header("Location: listeproduit.php?success=1&message");
            } else {
                header("Location: ajouterProduit.php?success=0&message");
            }
            
        } catch (Exception $e) {
            header("Location: ajouterProduit.php?success=0&message=Erreur_" . urlencode($e->getMessage()));
        }
        
        exit();
    } else {
        header("Location: ajouterProduit.php");
        exit();
    }
?>