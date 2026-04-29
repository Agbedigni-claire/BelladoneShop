<?php
include_once ('../../auth_system/config/database.php');

class Produits {
    private $id;
    private $nom;
    private $description;
    private $prix;
    private $quantite;
    private $categorie_id;
    private $date_ajout;
    private $conn;
    
    
    public function __construct($conn, String $nom = "", String $description = "", float $prix = 0, int $quantite = 0, int $categorie_id = 0, String $date_ajout = "") {
        $this->conn = $conn;
        $this->nom = $nom;
        $this->description = $description;
        $this->prix = $prix;
        $this->quantite = $quantite;  
        $this->categorie_id = $categorie_id;
        $this->date_ajout = $date_ajout;
    }
    
    // Getters et Setters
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
    
    public function getPrix() {
        return $this->prix;
    }
    
    public function setPrix($prix) {
        $this->prix = $prix;
    }

    public function getQuantite() {
        return $this->quantite;
    }
    
    public function setQuantite($quantite) {
        $this->quantite = $quantite;
    }

    public function getCategorieId() {
        return $this->categorie_id;
    }
    
    public function setCategorieId($categorie_id) {
        $this->categorie_id = $categorie_id;
    }

    public function getDateAjout() {
        return $this->date_ajout;
    }
    
    public function setDateAjout($date_ajout) {
        $this->date_ajout = $date_ajout;
    }

    public function ajouterproduit() {
        try {
            $sql = "INSERT INTO produits (nom, description, prix, quantite, id_categorie, date_ajout) 
                    VALUES (:nom, :description, :prix, :quantite, :id_categorie, :date_ajout)";
            
            $stmt = $this->conn->prepare($sql);
            
            
            $dateAjout = empty($this->date_ajout) ? date('Y-m-d H:i:s') : $this->date_ajout;
            
            $resultat = $stmt->execute([
                ':nom' => $this->nom,
                ':description' => $this->description,
                ':prix' => $this->prix,
                ':quantite' => $this->quantite,
                ':id_categorie' => $this->categorie_id,
                ':date_ajout' => $dateAjout
            ]);
            
            if ($resultat) {
                $this->id = $this->conn->lastInsertId();
                return true;
            }
            
            return false;
            
        } catch (PDOException $e) {
            echo "Erreur lors de l'ajout du produit: " . $e->getMessage();
            return false;
        }
    }

    public function getProduitById($id) {
        try {
            $sql = "SELECT * FROM produits WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return false;
        }
    }

    
    public function modifierproduit() {
        try {
            $sql = "UPDATE produits 
                    SET nom = :nom, 
                        description = :description, 
                        prix = :prix, 
                        quantite = :quantite, 
                        id_categorie = :categorie_id
                    WHERE id = :id";
            
            $stmt = $this->conn->prepare($sql);
            
            return $stmt->execute([
                ':nom' => $this->nom,
                ':description' => $this->description,
                ':prix' => $this->prix,
                ':quantite' => $this->quantite,
                ':categorie_id' => $this->categorie_id,
                ':id' => $this->id
            ]);
            
        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return false;
        }
    }

    
    public function supprimerproduit() {
        try {
            $sql = "DELETE FROM produits WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            
            return $stmt->execute([':id' => $this->id]);
            
        } catch (PDOException $e) {
            echo "Erreur lors de la suppression : " . $e->getMessage();
            return false;
        }
    }

    public function afficherproduits() {
        try {
            $sql = "SELECT p.*, c.nom_categorie 
                    FROM produits p 
                    LEFT JOIN categories c ON p.id_categorie = c.id 
                    ORDER BY p.date_ajout DESC";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            echo "Erreur lors de l'affichage des produits : " . $e->getMessage();
            return [];
        }
    }
    
    public function rechercherProduit($terme) {
        try {
            $sql = "SELECT p.*, c.nom_categorie 
                    FROM produits p 
                    LEFT JOIN categories c ON p.id_categorie = c.id
                    WHERE p.nom LIKE :terme OR p.description LIKE :terme";
            
            $stmt = $this->conn->prepare($sql);
            $likeTerme = '%' . $terme . '%';
            
            $stmt->execute([':terme' => $likeTerme]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            echo "Erreur lors de la recherche du produit : " . $e->getMessage();
            return [];
        }
    }
}
?>