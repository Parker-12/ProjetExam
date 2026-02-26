<?php
require_once 'models/Classe.php';
require_once 'models/Niveau.php';
require_once 'models/Module.php';
require_once 'models/Etudiant.php';

class ClassesController 
{
    
    public function index() 
    {
    
        $classeModel = new Classe();
        $classes = $classeModel->getAll();
        
    
        foreach ($classes as $key => $classe) 
        {
            $classes[$key]['nb_etudiants'] = $classeModel->countEtudiants($classe['id']);
            $classes[$key]['moyenne_generale'] = $classeModel->getMoyenneGenerale($classe['id']);
        }
        
        include 'views/classes/index.php';
    }
    
    public function create() 
    {
        $niveauModel = new Niveau();
        $niveaux = $niveauModel->getAll();
        include 'views/classes/create.php';
    }
    
    public function store() 
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') 
        {
            $classeModel = new Classe();
            $classeModel->nom = $_POST['nom'];
            $classeModel->niveau_id = $_POST['niveau_id'];
            $classeModel->capacite = $_POST['capacite'] ?? 50;
            
            if ($classeModel->create()) 
            {
                $_SESSION['success'] = "Classe ajoutée avec succès !";
                header('Location: index.php?page=classes');
                exit();
            } 
            else 
            {
                $_SESSION['error'] = "Erreur lors de l'ajout de la classe.";
                header('Location: index.php?page=classes&action=create');
                exit();
            }
        }
    }
    
    public function view($id) 
    {
        $classeModel = new Classe();
        $etudiantModel = new Etudiant();
        
        $classe = $classeModel->getById($id);
        $etudiants = $etudiantModel->getByClasse($id);
        $modules = $classeModel->getModules($id);
        $moyenne_generale = $classeModel->getMoyenneGenerale($id);
        
        
        foreach ($etudiants as $key => $etudiant) 
        {
            $etudiants[$key]['moyenne'] = $etudiantModel->getMoyenne($etudiant['id']);
            $etudiants[$key]['statut'] = $etudiantModel->getStatut($etudiant['id']);
        }
        
        include 'views/classes/view.php';
    }
    
    public function addModule($classe_id) 
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') 
        {
            $classeModel = new Classe();
            $module_id = $_POST['module_id'];
            
            if ($classeModel->addModule($classe_id, $module_id)) 
            {
                $_SESSION['success'] = "Module ajouté à la classe avec succès !";
            } 
            else 
            {
                $_SESSION['error'] = "Erreur lors de l'ajout du module.";
            }
            
            header('Location: index.php?page=classes&action=view&id=' . $classe_id);
            exit();
        } 
        else 
        {
            $classeModel = new Classe();
            $moduleModel = new Module();
            
            $classe = $classeModel->getById($classe_id);
            $tous_modules = $moduleModel->getAll();
            $modules_classe = $classeModel->getModules($classe_id);
            
           
            $modules_disponibles = [];
            foreach ($tous_modules as $module) 
            {
                $deja_present = false;
                foreach ($modules_classe as $mc) 
                {
                    if ($mc['id'] == $module['id']) 
                    {
                        $deja_present = true;
                        break;
                    }
                }
                if (!$deja_present) 
                {
                    $modules_disponibles[] = $module;
                }
            }
            
            include 'views/classes/add_module.php';
        }
    }
}
