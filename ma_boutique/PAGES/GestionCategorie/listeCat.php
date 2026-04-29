<?php
    include_once  ('../../auth_system/config/database.php');
    include ('classes_Categorie.php');

    $objet_connexion = new Database();
    $conn = $objet_connexion->getDBConnection();

    $mes_categories = new Categorie($conn, "", "");
    $categories = $mes_categories->affichercategorie();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/liste.css">
    <title>Liste des catégories</title>
</head>
<body>
    <h1>Liste des catégories</h1>
    <a href="ajouterCategorie.php">Ajouter une nouvelle catégorie</a>
    <a href="../../dashboard">Accueil</a>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $categorie) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($categorie['id']); ?></td>
                    <td><?php echo ($categorie['nom_categorie']); ?></td>
                    <td><?php echo ($categorie['Description']); ?></td>
                    <td>
                        <a href="modifierCategorie.php?id=<?php echo $categorie['id']; ?>">Modifier</a>
                        <form action="supprimercategorie.php" method="post" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $categorie['id']; ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>