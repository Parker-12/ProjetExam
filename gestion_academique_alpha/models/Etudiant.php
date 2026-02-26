<?php
require_once __DIR__ . '/../config/database.php';

class Etudiant 
{
    private $conn;
    private $table = 'etudiants';
    
    public $id;
    public $matricule;
    public $nom;
    public $prenom;
    public $date_naissance;
    public $email;
    public $telephone;
    public $classe_id;
    public $photo;
    
    public function __construct() 
    {
        $this->conn = Database::getInstance()->getConnection();
    }
    
   
    public function create() 
    {
        $query = "INSERT INTO " . $this->table . " 
                  (matricule, nom, prenom, date_naissance, email, telephone, classe_id, photo) 
                  VALUES (:matricule, :nom, :prenom, :date_naissance, :email, :telephone, :classe_id, :photo)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':matricule', $this->matricule);
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':prenom', $this->prenom);
        $stmt->bindParam(':date_naissance', $this->date_naissance);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':telephone', $this->telephone);
        $stmt->bindParam(':classe_id', $this->classe_id);
        $stmt->bindParam(':photo', $this->photo);
        
        return $stmt->execute();
    }
    

    public function getAll() 
    {
        $query = "SELECT e.*, c.nom as classe_nom, n.nom as niveau_nom
                  FROM " . $this->table . " e
                  INNER JOIN classes c ON e.classe_id = c.id
                  INNER JOIN niveaux n ON c.niveau_id = n.id
                  ORDER BY e.matricule ASC"; 
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    
    public function getById($id) 
    {
        $query = "SELECT e.*, c.nom as classe_nom, c.niveau_id, n.nom as niveau_nom
                  FROM " . $this->table . " e
                  INNER JOIN classes c ON e.classe_id = c.id
                  INNER JOIN niveaux n ON c.niveau_id = n.id
                  WHERE e.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    

    public function getByMatricule($matricule) 
    {
        $query = "SELECT e.*, c.nom as classe_nom, n.nom as niveau_nom
                  FROM " . $this->table . " e
                  INNER JOIN classes c ON e.classe_id = c.id
                  INNER JOIN niveaux n ON c.niveau_id = n.id
                  WHERE e.matricule = :matricule";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':matricule', $matricule);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    
    public function getByClasse($classe_id) 
    {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE classe_id = :classe_id 
                  ORDER BY matricule ASC"; 
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':classe_id', $classe_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    
    public function getMoyenne($etudiant_id) 
    {
        $query = "SELECT m.coefficient, AVG(e.note) as moyenne_module
                  FROM evaluations e
                  INNER JOIN modules m ON e.module_id = m.id
                  WHERE e.etudiant_id = :etudiant_id 
                  AND e.type_evaluation IN ('devoir', 'examen')
                  GROUP BY m.id, m.coefficient";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':etudiant_id', $etudiant_id);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($results)) return 0;
        
        $total_notes = 0;
        $total_coeff = 0;
        
        foreach ($results as $row) 
        {
            $total_notes += $row['moyenne_module'] * $row['coefficient'];
            $total_coeff += $row['coefficient'];
        }
        
        return $total_coeff > 0 ? round($total_notes / $total_coeff, 2) : 0;
    }
    
    
    public function getMeilleurEtudiantClasse($classe_id) 
    {
        $etudiants = $this->getByClasse($classe_id);
        $meilleur = null;
        $meilleure_moyenne = 0;
        
        foreach ($etudiants as $etudiant) 
        {
            $moyenne = $this->getMoyenne($etudiant['id']);
            if ($moyenne > $meilleure_moyenne) 
            {
                $meilleure_moyenne = $moyenne;
                $meilleur = $etudiant;
                $meilleur['moyenne'] = $moyenne;
            }
        }
        
        return $meilleur;
    }
    
    
    public function getMeilleurEtudiantNiveau($niveau_id)
    {
    
        $query = "
            SELECT e.*, c.nom AS classe_nom
            FROM " . $this->table . " e
            INNER JOIN classes c ON e.classe_id = c.id
            WHERE c.niveau_id = :niveau_id
            ORDER BY e.matricule ASC
        ";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':niveau_id', $niveau_id, PDO::PARAM_INT);
        $stmt->execute();
        $etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        $meilleur = null;
        $meilleure_moyenne = 0;
    
        
        foreach ($etudiants as $etudiant) 
        {
            
            $moyenne = $this->getMoyenne($etudiant['id']);
    
           
            if ($moyenne > $meilleure_moyenne) 
            {
                $meilleure_moyenne = $moyenne;
                $meilleur = $etudiant;
                $meilleur['moyenne'] = $moyenne; 
            }
        }
    
        
        return $meilleur;
    }
    
    
    public function getEtudiantsSuperieursClasse($classe_id) 
    {
        $etudiants = $this->getByClasse($classe_id);
        $classe = new Classe();
        $moyenne_classe = $classe->getMoyenneGenerale($classe_id);
        
        $etudiants_sup = [];
        foreach ($etudiants as $etudiant) 
        {
            $moyenne_etudiant = $this->getMoyenne($etudiant['id']);
            if ($moyenne_etudiant > $moyenne_classe) 
            {
                $etudiant['moyenne'] = $moyenne_etudiant;
                $etudiants_sup[] = $etudiant;
            }
        }
        
        return $etudiants_sup;
    }
    

    public function getEvaluations($etudiant_id) 
    {
        $query = "SELECT e.*, m.nom as module_nom, m.code as module_code, m.coefficient
                  FROM evaluations e
                  INNER JOIN modules m ON e.module_id = m.id
                  WHERE e.etudiant_id = :etudiant_id
                  ORDER BY e.date_evaluation DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':etudiant_id', $etudiant_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    
    public function getStatut($etudiant_id) 
    {
        $moyenne = $this->getMoyenne($etudiant_id);
        
        if ($moyenne >= 10) return 'Admis';
        elseif ($moyenne >= 5) return 'Ajourné';
        else return 'Exclu';
    }
}
