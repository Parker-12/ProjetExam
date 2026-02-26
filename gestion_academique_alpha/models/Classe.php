<?php
require_once __DIR__ . '/../config/database.php';

class Classe 
{
    private $conn;
    private $table = 'classes';
    
    public $id;
    public $nom;
    public $niveau_id;
    public $capacite;
    
    public function __construct() 
    {
        $this->conn = Database::getInstance()->getConnection();
    }
    
    
    public function create() 
    {
        $query = "INSERT INTO " . $this->table . " (nom, niveau_id, capacite) 
                  VALUES (:nom, :niveau_id, :capacite)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':niveau_id', $this->niveau_id);
        $stmt->bindParam(':capacite', $this->capacite);
        
        return $stmt->execute();
    }
    
    
    public function getAll() 
    {
        $query = "SELECT c.*, n.nom as niveau_nom 
                  FROM " . $this->table . " c
                  INNER JOIN niveaux n ON c.niveau_id = n.id
                  ORDER BY n.id, c.nom";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    
    public function getById($id) 
    {
        $query = "SELECT c.*, n.nom as niveau_nom 
                  FROM " . $this->table . " c
                  INNER JOIN niveaux n ON c.niveau_id = n.id
                  WHERE c.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    
    public function getByNiveau($niveau_id) 
    {
        $query = "SELECT * FROM " . $this->table . " WHERE niveau_id = :niveau_id ORDER BY nom";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':niveau_id', $niveau_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    
    public function getMoyenneGenerale($classe_id) 
    {
        $query = "SELECT AVG(note) as moyenne
                  FROM evaluations ev
                  INNER JOIN etudiants e ON ev.etudiant_id = e.id
                  WHERE e.classe_id = :classe_id 
                  AND ev.type_evaluation IN ('devoir', 'examen')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':classe_id', $classe_id);
        $stmt->execute();
        $result = $stmt->fetch();
        return round($result['moyenne'], 2);
    }
    
    
    public function countEtudiants($classe_id) 
    {
        $query = "SELECT COUNT(*) as total FROM etudiants WHERE classe_id = :classe_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':classe_id', $classe_id);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    
    public function addModule($classe_id, $module_id) 
    {
        $query = "INSERT INTO classe_module (classe_id, module_id) VALUES (:classe_id, :module_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':classe_id', $classe_id);
        $stmt->bindParam(':module_id', $module_id);
        return $stmt->execute();
    }
    
  
    public function getModules($classe_id) 
    {
        $query = "SELECT m.* 
                  FROM modules m
                  INNER JOIN classe_module cm ON m.id = cm.module_id
                  WHERE cm.classe_id = :classe_id
                  ORDER BY m.nom";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':classe_id', $classe_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
