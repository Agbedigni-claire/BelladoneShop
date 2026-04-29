<?php
    include_once ('../../../auth_system/config/database.php');
    

    // Connexion à la base de données
    $objet_connexion = new Database();
    $conn = $objet_connexion->getDBConnection();

    // Récupérer toutes les catégories
    $query_cat = "SELECT * FROM categories ORDER BY nom_categorie ASC";
    $stmt_cat = $conn->prepare($query_cat);
    $stmt_cat->execute();
    $categories = $stmt_cat->fetchAll(PDO::FETCH_ASSOC);


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaire des Produits par Catégorie</title>
    <link rel="stylesheet" href="../../../assets/css/listeprod2.css">
</head>
<body>

    <div class="container">
        <h1>Inventaire des Produits par Catégorie</h1>

      

        <div class="actions">
            <a href="../../../dashboard.php" class="btn btn-secondary">Retour à l'accueil</a>
        </div>
        <?php foreach ($categories as $categorie): ?>
            <?php
                // Récupérer les produits de cette catégorie
                $query_prod = "SELECT * FROM produits WHERE id_categorie = :id_cat ORDER BY nom ASC";
                $stmt_prod = $conn->prepare($query_prod);
                $stmt_prod->execute([':id_cat' => $categorie['id']]);
                $produits = $stmt_prod->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <div class="category-section">
                <div class="category-header">
                    <h2><?php echo htmlspecialchars($categorie['nom_categorie']); ?></h2>
                </div>

                <?php if (count($produits) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Nom du produit</th>
                                <th>Description</th>
                                <th>Prix</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produits as $produit): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                                    <td><?php echo htmlspecialchars($produit['description']); ?></td>
                                    <td><?php echo number_format($produit['prix'], 2, ',', ' '); ?> FCFA</td>
                                    <td>
                                        <?php 
                                            $qte = $produit['quantite'];
                                            if ($qte == 0) echo '<span class="stock-out">Rupture</span>';
                                            elseif ($qte < 10) echo '<span class="stock-low">' . $qte . '</span>';
                                            else echo '<span class="stock-ok">' . $qte . '</span>';
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-msg">Aucun produit dans cette catégorie.</div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

    
    </div>

</body>
</html>