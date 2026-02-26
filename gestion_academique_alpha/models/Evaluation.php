<?php
require_once __DIR__ . '/../config/database.php';

class Evaluation 
{
    private $conn;
    private $table = 'evaluations';
    
    public $id;
    public $etudiant_id;
    public $module_id;
    public $type_evaluation;
    public $note;
    public $date_evaluation;
    public $commentaire;
    
    public function __construct() 
    {
        $this->conn = Database::getInstance()->getConnection();
    }
    
    
    public function create() 
    {
        $query = "INSERT INTO " . $this->table . " 
                  (etudiant_id, module_id, type_evaluation, note, date_evaluation, commentaire) 
                  VALUES (:etudiant_id, :module_id, :type_evaluation, :note, :date_evaluation, :commentaire)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':etudiant_id', $this->etudiant_id);
        $stmt->bindParam(':module_id', $this->module_id);
        $stmt->bindParam(':type_evaluation', $this->type_evaluation);
        $stmt->bindParam(':note', $this->note);
        $stmt->bindParam(':date_evaluation', $this->date_evaluation);
        $stmt->bindParam(':commentaire', $this->commentaire);
        
        return $stmt->execute();
    }
    
    
    public function update($id) 
    {
        $query = "UPDATE " . $this->table . " 
                  SET type_evaluation = :type_evaluation, 
                      note = :note, 
                      date_evaluation = :date_evaluation,
                      commentaire = :commentaire
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':type_evaluation', $this->type_evaluation);
        $stmt->bindParam(':note', $this->note);
        $stmt->bindParam(':date_evaluation', $this->date_evaluation);
        $stmt->bindParam(':commentaire', $this->commentaire);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
    
    
    public function delete($id) 
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    
    public function getByMatriculeAndCode($matricule, $code_module) 
    {
        $query = "SELECT e.* 
                  FROM " . $this->table . " e
                  INNER JOIN etudiants et ON e.etudiant_id = et.id
                  INNER JOIN modules m ON e.module_id = m.id
                  WHERE et.matricule = :matricule AND m.code = :code_module
                  ORDER BY e.date_evaluation DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':matricule', $matricule);
        $stmt->bindParam(':code_module', $code_module);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    
    public function getAll() 
    {
        $query = "SELECT e.*, 
                         et.matricule, et.nom as etudiant_nom, et.prenom as etudiant_prenom,
                         m.code as module_code, m.nom as module_nom,
                         c.nom as classe_nom
                  FROM " . $this->table . " e
                  INNER JOIN etudiants et ON e.etudiant_id = et.id
                  INNER JOIN modules m ON e.module_id = m.id
                  INNER JOIN classes c ON et.classe_id = c.id
                  ORDER BY e.date_evaluation DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    
    public function getById($id) 
    {
        $query = "SELECT e.*, 
                         et.matricule, et.nom as etudiant_nom, et.prenom as etudiant_prenom,
                         m.code as module_code, m.nom as module_nom
                  FROM " . $this->table . " e
                  INNER JOIN etudiants et ON e.etudiant_id = et.id
                  INNER JOIN modules m ON e.module_id = m.id
                  WHERE e.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
   
    public function getByEtudiant($etudiant_id) 
    {
        $query = "SELECT e.*, m.code as module_code, m.nom as module_nom, m.coefficient
                  FROM " . $this->table . " e
                  INNER JOIN modules m ON e.module_id = m.id
                  WHERE e.etudiant_id = :etudiant_id
                  ORDER BY e.date_evaluation DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':etudiant_id', $etudiant_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    
    public function getByModule($module_id)
    {
        $query = "SELECT e.*, 
                         et.matricule, et.nom as etudiant_nom, et.prenom as etudiant_prenom
                  FROM " . $this->table . " e
                  INNER JOIN etudiants et ON e.etudiant_id = et.id
                  WHERE e.module_id = :module_id
                  ORDER BY e.date_evaluation DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':module_id', $module_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
