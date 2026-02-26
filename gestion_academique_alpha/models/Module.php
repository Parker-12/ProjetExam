<?php
require_once __DIR__ . '/../config/database.php';

class Module 
{
    private $conn;
    private $table = 'modules';
    
    public $id;
    public $code;
    public $nom;
    public $coefficient;
    public $description;
    
    public function __construct() 
    {
        $this->conn = Database::getInstance()->getConnection();
    }
    
    
    public function create() 
    {
        $query = "INSERT INTO " . $this->table . " (code, nom, coefficient, description) 
                  VALUES (:code, :nom, :coefficient, :description)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':code', $this->code);
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':coefficient', $this->coefficient);
        $stmt->bindParam(':description', $this->description);
        
        return $stmt->execute();
    }
    
    
    public function getAll() 
    {
        $query = "SELECT * FROM " . $this->table . " ORDER BY nom";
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
    
    
    public function getByCode($code) 
    {
        $query = "SELECT * FROM " . $this->table . " WHERE code = :code";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':code', $code);
        $stmt->execute();
        return $stmt->fetch();
    }
    

    public function getClasses($module_id) 
    {
        $query = "SELECT c.*, n.nom as niveau_nom
                  FROM classes c
                  INNER JOIN classe_module cm ON c.id = cm.classe_id
                  INNER JOIN niveaux n ON c.niveau_id = n.id
                  WHERE cm.module_id = :module_id
                  ORDER BY n.id, c.nom";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':module_id', $module_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    
    public function isInClasse($module_id, $classe_id) 
    {
        $query = "SELECT COUNT(*) as count FROM classe_module 
                  WHERE module_id = :module_id AND classe_id = :classe_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':module_id', $module_id);
        $stmt->bindParam(':classe_id', $classe_id);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
}
