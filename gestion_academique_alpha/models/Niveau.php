<?php
require_once __DIR__ . '/../config/database.php';

class Niveau 
{
    private $conn;
    private $table = 'niveaux';
    
    public $id;
    public $nom;
    public $description;
    
    public function __construct() 
    {
        $this->conn = Database::getInstance()->getConnection();
    }
    
    
    public function create() 
    {
        $query = "INSERT INTO " . $this->table . " (nom, description) VALUES (:nom, :description)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':description', $this->description);
        
        return $stmt->execute();
    }
    

    public function getAll() 
    {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    
    public function getById($id) 
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    

    public function hasNoClasses($niveau_id) 
    {
        $query = "SELECT COUNT(*) as count FROM classes WHERE niveau_id = :niveau_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':niveau_id', $niveau_id);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] == 0;
    }
    

    public function getAllWithClasses() 
    {
        $query = "SELECT n.*, c.id as classe_id, c.nom as classe_nom, c.capacite
                  FROM " . $this->table . " n
                  LEFT JOIN classes c ON n.id = c.niveau_id
                  ORDER BY n.id, c.nom";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    

    public function countEtudiantsByNiveau($niveau_id) 
    {
        $query = "SELECT COUNT(DISTINCT e.id) as total
                  FROM etudiants e
                  INNER JOIN classes c ON e.classe_id = c.id
                  WHERE c.niveau_id = :niveau_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':niveau_id', $niveau_id);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }
}
