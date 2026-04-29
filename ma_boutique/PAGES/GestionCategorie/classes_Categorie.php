<?php
include_once ('../../auth_system/config/database.php');

class Categorie {
    private $id;
    private $nom;
    private $description;
    private $conn;
    
    public function __construct($conn, String $nom = "", String $description = "") {
        $this->conn = $conn;
        $this->nom = $nom;
        $this->description = $description;
    }
    
    public function getId() {
        return $this->id;
    }
    
    public function setId($id) {
        $this->id = $id;
    }
    
    public function getNom() {
        return $this->nom;
    }
    
    public function setNom($nom) {
        $this->nom = $nom;
    }
    
    public function getDescription() {
        return $this->description;
    }
    
    public function setDescription($description) {
        $this->description = $description;
    }

    public function ajoutercategorie() {
        try {
            $sql = "INSERT INTO categories (nom_categorie, Description) 
                    VALUES (:nom_categorie, :description)";
            
            $stmt = $this->conn->prepare($sql);
            $result = $stmt->execute([
                ':nom_categorie' => $this->nom,
                ':description' => $this->description
            ]);
            
            if ($result) {
                $this->id = $this->conn->lastInsertId();
                return true;
            }
            return false;
            
        } catch (PDOException $e) {
            echo "Erreur lors de l'ajout de la categorie: " . $e->getMessage();
            return false;
        }
    }

    public function modifiercategorie() {
        try {
            $sql = "UPDATE categories SET 
                    nom_categorie = :nom_categorie,
                    Description = :description
                    WHERE id = :id";
            
            $stmt = $this->conn->prepare($sql);
            
            return $stmt->execute([
                ':nom_categorie' => $this->nom,
                ':description' => $this->description,
                ':id' => $this->id
            ]);
            
        } catch (PDOException $e) {
            echo "Erreur lors de la modification de la categorie : " . $e->getMessage();
            return false;
        }
    }

    public function supprimercategorie() {
        try {
            $sql = "DELETE FROM categories WHERE id = :id";
            $stmt = $this->conn->prepare($sql); 
            
            return $stmt->execute([':id' => $this->id]);
            
        } catch (PDOException $e) {
            echo "Erreur lors de la suppression de la categorie : " . $e->getMessage();
            return false;
        }
    }

    public function affichercategorie() {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM categories");        
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            echo "Erreur lors de l'affichage des categories : " . $e->getMessage();
            return [];
        }
    }
}
?>