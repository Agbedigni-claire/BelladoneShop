<?php
    include_once  ('../../auth_system/config/database.php');
    include_once ('classes_Categorie.php');


    if ($_POST) {
    
    
        $nom = $_POST['nom'];
        $description= $_POST['description'];
        //echo "Nom: " . $nom . "<br>";
        //echo "Description: " . $description . "<br>";
    
        if (!empty($nom) && !empty($description)) {
            
            try { $db = new Database(); $conn = $db->getDBConnection(); } catch (Exception $e) { echo "Erreur de connexion à la base de données: " . $e->getMessage(); exit(); }
            
            try {$categorie = new Categorie($conn, $nom, $description);} catch (Exception $e) { echo "Erreur lors de la création de la catégorie: " . $e->getMessage(); exit(); }
    
            try { $categorie->ajoutercategorie(); } catch (Exception $e) { echo "Erreur lors de l'ajout de la catégorie: " . $e->getMessage(); exit(); }
            

                
            header("Location: listeCat.php?success=1&message=Succès");
            
        } else {
        
            header("Location: ../PAGES/GestionCategorie/ajouter_categorie.php?success=0&message=Champs_vides");
        }
    exit();

} 

?>