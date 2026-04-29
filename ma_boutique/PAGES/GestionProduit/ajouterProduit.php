<?php
    include_once ('../../auth_system/config/database.php');
    include_once ('classes_produit.php');
    include_once ('../GestionCategorie/classes_Categorie.php');

    $objet_connexion = new Database();
    $conn = $objet_connexion->getDBConnection();

    $mes_categories = new Categorie($conn, "", "");
    $categories = $mes_categories->affichercategorie();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../../assets/css/ajouterProduit.css">
    <title>Ajouter produit</title>
</head>
<body>
    <main>
        <div class="form-container">
            <h3 style="text-align: center">Ajouter Produit</h3>
            <form method="POST" action="traitement_produit.php">
            
                <div>
                    <label for="nom">NOM </label>
                    <input type="text" name="nom" id="nom" required>
                </div><br>
                
                <div>
                    <label for="description">DESCRIPTION </label>
                    <textarea name="description" id="description" rows="4" required></textarea>
                </div><br>
                
                <div>
                    <label for="prix">PRIX </label>
                    <input type="number" step="0.01" name="prix" id="prix" required>
                </div><br>
                
                <div>
                    <label for="quantite">QUANTITÉ </label>
                    <input type="number" name="quantite" id="quantite" required>
                </div><br>
                
                <div class="form-group">
                    <label for="id_categorie">Catégorie </label>
                    <select id="id_categorie" name="id_categorie" required>
                        <option value="">-- Sélectionner une catégorie --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['id']); ?>">
                                <?php echo htmlspecialchars($cat['nom_categorie']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div><br>
               
                <div>
                    <button type="submit">Ajouter le produit</button>
                    <a href="listeProduit.php">Retour à la liste</a>
                    <a href="../../dashboard">Accueil</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>