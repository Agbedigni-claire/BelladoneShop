<?php
session_start();
include_once ('../../auth_system/config/database.php');
include_once ('classes_Categorie.php');

$messagesuccess = "";
$messageerreur = "";

// Récupérer la catégorie existante pour l'affichage
$categorieActuelle = null;
if (isset($_GET['id'])) {
    $objet_connexion = new Database();
    $conn = $objet_connexion->getDBConnection();
    
    $mes_categories = new Categorie($conn);
    $categories = $mes_categories->affichercategorie();
    
    foreach ($categories as $cat) {
        if ($cat['id'] == $_GET['id']) {
            $categorieActuelle = $cat;
            break;
        }
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = htmlspecialchars(trim($_POST['id']));
    $nom = htmlspecialchars(trim($_POST['nom']));
    $description = htmlspecialchars(trim($_POST['description']));

    // ✅ LOGIQUE CORRIGÉE
    if (empty($id) || empty($nom) || empty($description)) {
        $messageerreur = "Tous les champs sont obligatoires.";
    } else {
        $objet_connexion = new Database();
        $conn = $objet_connexion->getDBConnection();
        
        $modifiercategorie = new Categorie($conn, $nom, $description);
        $modifiercategorie->setId($id);
        
        if ($modifiercategorie->modifiercategorie()) {
            header("Location: listeCat.php?success=1&message=Modification_reussie");
            exit();
        } else {
            $messageerreur = "Erreur lors de la modification de la categorie.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/mod.css">
    <title>Modifier Catégorie</title>
</head>
<body>
    <div>
        <h1>Modifier une Catégorie</h1>
        
        <?php if (!empty($messageerreur)): ?>
            <p style="color: red;"><?php echo $messageerreur; ?></p>
        <?php endif; ?>
        
        <?php if ($categorieActuelle): ?>
            <form method="post">
                <input type="hidden" name="id" value="<?php echo $categorieActuelle['id']; ?>">
                
                <div>
                    <label for="nom">Nom</label>
                    <input type="text" name="nom" id="nom" value="<?php echo htmlspecialchars($categorieActuelle['nom_categorie']); ?>">
                </div><br>
                
                <div>
                    <label for="description">Description</label>
                    <input type="text" name="description" id="description" value="<?php echo htmlspecialchars($categorieActuelle['Description']); ?>">
                </div><br>
                
                <button type="submit">Modifier Catégorie</button>
            </form>
        <?php else: ?>
            <p>Catégorie introuvable.</p>
        <?php endif; ?>     
        <a href="listeCat.php">Retour à la liste des catégories</a>
    </div>
</body>
</html>