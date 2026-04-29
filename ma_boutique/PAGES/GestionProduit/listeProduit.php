<?php
    include_once ('../../auth_system/config/database.php');
    include_once ('../GestionCategorie/classes_Categorie.php');
    include_once ('classes_produit.php');

    $objet_connexion = new Database();
    $conn = $objet_connexion->getDBConnection();

    $mes_produits = new Produits($conn);
    
    if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
        $terme = trim($_GET['search']);
        $produits = $mes_produits->rechercherProduit($terme);
    } else {
        $produits = $mes_produits->afficherproduits();
    }
    
    $message = "";
    $messageType = "";
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 1) {
            $messageType = "success";
            $message = isset($_GET['message']) ? str_replace('_', ' ', $_GET['message']) : "";
        } else {
            $messageType = "error";
            $message = isset($_GET['message']) ? str_replace('_', ' ', $_GET['message']) : "";
        }
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/listeprod.css">
    <title>Liste des produits</title>
   
</head>
<body>
    <h1>Liste des produits</h1>
    <a href="../../dashboard">Accueil</a></br></br></br>
    
    <?php if (!empty($message)): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    
    <a href="ajouterProduit.php">Ajouter un nouveau produit</a></br></br>

    <div>
        <form method="GET">
            <input type="text" 
                   name="search" 
                   placeholder="Rechercher un produit..."
                   value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit">Rechercher</button></br></br>
        </form>
        <?php if (isset($_GET['search'])): ?>
            <a href="listeProduit.php">Réinitialiser la recherche</a>
        <?php endif; ?>
    </div>

    <?php if ($produits && count($produits) > 0): ?>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Date d'ajout</th>
                    <th>Catégorie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $produit): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($produit['id']); ?></td>
                        <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                        <td><?php echo htmlspecialchars($produit['description']); ?></td>
                        <td><?php echo number_format($produit['prix'], 2); ?> </td>
                        <td><?php echo htmlspecialchars($produit['quantite']); ?></td>
                        <td><?php echo htmlspecialchars($produit['date_ajout']); ?></td>
                        <td><?php echo htmlspecialchars($produit['nom_categorie'] ?? 'N/A'); ?></td>
                        <td>
                            <a href="modifierProduit.php?id=<?php echo $produit['id']; ?>">Modifier</a> |
                            <a href="supprimerProduit.php?id=<?php echo $produit['id']; ?>" 
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucun produit trouvé.</p>
    <?php endif; ?>
</body>
</html>