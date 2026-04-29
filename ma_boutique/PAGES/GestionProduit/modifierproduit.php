<?php
    session_start();
    include_once ('../../auth_system/config/database.php');
    include_once ('../GestionCategorie/classes_Categorie.php');
    include_once ('classes_produit.php');

    $messagesuccess = "";
    $messageerreur = "";

    $objet_connexion = new Database();
    $conn = $objet_connexion->getDBConnection();

    
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header('Location: listeProduit.php');
        exit;
    }

    $id = intval($_GET['id']);

    // Récupérer le produit
    $produit_obj = new Produits($conn);
    $produit = $produit_obj->getProduitById($id);

    if (!$produit) {
        $messageerreur = "Produit introuvable.";
    }

    
    $categorie_obj = new Categorie($conn, "", "");
    $categories = $categorie_obj->affichercategorie();

    // Traitement du formulaire
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = htmlspecialchars(trim($_POST['nom']));
        $description = htmlspecialchars(trim($_POST['description']));
        $prix = floatval($_POST['prix']);
        $quantite = intval($_POST['quantite']);
        $categorie_id = intval($_POST['categorie_id']);

        // Validation
        if (empty($nom) || empty($description) || $prix <= 0 || $quantite < 0 || empty($categorie_id)) {
            $messageerreur = "Tous les champs sont obligatoires et doivent être valides.";
        } else {
            $modifierproduit = new Produits($conn, $nom, $description, $prix, $quantite, $categorie_id);
            $modifierproduit->setId($id);
            
            if ($modifierproduit->modifierproduit()) {
                header("Location: listeproduit.php?success=1&message=Modification_reussie");
                exit();
            } else {
                $messageerreur = "Erreur lors de la modification du produit.";
            }
        }
    }    
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/modprod.css">
    <title>Modifier un produit</title>
</head>
<body>
    <h1>Modifier un produit</h1>

    <?php if (!empty($messagesuccess)): ?>
        <p style="color: green;"><?php echo $messagesuccess; ?></p>
    <?php endif; ?>

    <?php if (!empty($messageerreur)): ?>
        <p style="color: red;"><?php echo $messageerreur; ?></p>
    <?php endif; ?>

    <?php if ($produit): ?>
        <form method="POST">
            <div>
                <label for="nom">Nom du produit </label><br>
                <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($produit['nom']); ?>" required>
            </div><br>

            <div>
                <label for="description">Description </label><br>
                <textarea id="description" name="description" rows="5" cols="50" required><?php echo htmlspecialchars($produit['description']); ?></textarea>
            </div><br>

            <div>
                <label for="prix">Prix </label><br>
                <input type="number" id="prix" name="prix" step="0.01" value="<?php echo htmlspecialchars($produit['prix']); ?>" required>
            </div><br>

            <div>
                <label for="quantite">Quantité </label><br>
                <input type="number" id="quantite" name="quantite" value="<?php echo htmlspecialchars($produit['quantite']); ?>" required>
            </div><br>

            <div>
                <label for="categorie_id">Catégorie </label><br>
                <select id="categorie_id" name="categorie_id" required>
                    <option value="">-- Sélectionner une catégorie --</option>
                    <?php if ($categories): ?>
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?php echo htmlspecialchars($categorie['id']); ?>"
                                    <?php echo ($produit['id_categorie'] == $categorie['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($categorie['nom_categorie']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div><br>

            <div>
                <button type="submit">Modifier le produit</button>
                <a href="listeProduit.php">Retour à la liste</a>
            </div>
        </form>
    <?php endif; ?>
</body>
</html>