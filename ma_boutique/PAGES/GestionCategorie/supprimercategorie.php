<?php
    session_start();
    include_once('classes_Categorie.php');
    include_once('../../auth_system/config/Database.php');

    $messagesuccess = "";
    $messageerreur = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $id = htmlspecialchars(trim($_POST['id']));
        
        
        $database = new Database();
        $conn = $database->getDBConnection() ;
        
       
        $supprimercategorie = new Categorie($conn);
        $supprimercategorie->setId($id);
        
        if ($supprimercategorie->supprimercategorie()) {
            $messagesuccess = "";
        } else {
            $messageerreur = "Erreur lors de la suppression de la categorie.";
        }
    }
?>