<?php
    session_start();
    include_once ('../../auth_system/config/database.php');
    include_once ('classes_produit.php');

    $messagesuccess = "";
    $messageerreur = "";

    $objet_connexion = new Database();
    $conn = $objet_connexion->getDBConnection();

    
    if (isset($_GET['id']) && !empty($_GET['id'])) {
        $id = intval($_GET['id']);
        
        $supprimerproduit = new Produits($conn);
        $supprimerproduit->setId($id);
        
        if ($supprimerproduit->supprimerproduit()) {
            header("Location: listeproduit.php?success=1&message");
        } else {
            header("Location: listeproduit.php?success=0&message");
        }
    } else {
        header("Location: listeproduit.php?success=0&message=ID_manquant");
    }
    
    exit();
?>