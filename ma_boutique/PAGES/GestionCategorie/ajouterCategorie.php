<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="../../assets/css/ajoutcagaterie.css">
    <title>Ajouter Categorie</title>
</head>
<body>
    <div>
        <h1>Ajouter une Categorie</h1>
       
        <form action="traitementcategorie.php" method="post">
           
            <div>
                <label for="nomCategorie">Nom</label>
                <input type="text" name="nom" id="nom">
            </div></br></br></br>
             <div>
                <label for="description">Description</label>
                <input type="text" name="description" id="description">
            </div></br></br></br>
           
            <button type="submit">Ajouter Categorie </button>
        </form>
        <a href="listeCat.php">Retour à la liste des catégories</a>
        <a href="../../dashboard">Accueil</a>
    </div>

    
</body>
</html>