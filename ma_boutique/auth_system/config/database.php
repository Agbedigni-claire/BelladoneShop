<?php
class Database {
    // Configuration de la base de données
    private $host = 'localhost';
    private $user = 'root';
    private $pass = '';
    private $name = 'auth_system';

    public function getDBConnection() 
        {
            try 
                {
                    $conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->name . ";charset=utf8mb4",$this->user,$this->pass,
                        [
                            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,      
                        ]);  

                    return $conn;

                } 
            catch(PDOException $e) 
                {
                    die("Erreur de connexion à la base de données: " . $e->getMessage());
                }
            }
}


    

?>
