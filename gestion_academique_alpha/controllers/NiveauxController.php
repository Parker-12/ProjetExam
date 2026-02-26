<?php
require_once 'models/Niveau.php';
require_once 'models/Classe.php';

class NiveauxController 
{
    
    public function index() 
    {
        $niveauModel = new Niveau();
        $niveaux = $niveauModel->getAll();
        
        
        $niveaux_avec_classes = [];
        foreach ($niveaux as $niveau) 
        {
            $classeModel = new Classe();
            $classes = $classeModel->getByNiveau($niveau['id']);
            $has_no_classes = $niveauModel->hasNoClasses($niveau['id']);
            
            $niveaux_avec_classes[] = 
            [
                'niveau' => $niveau,
                'classes' => $classes,
                'has_no_classes' => $has_no_classes
            ];
        }
        
        include 'views/niveaux/index.php';
    }
    
    public function create()
    {
        include 'views/niveaux/create.php';
    }
    
    public function store() 
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') 
        {
            $niveauModel = new Niveau();
            $niveauModel->nom = $_POST['nom'];
            $niveauModel->description = $_POST['description'] ?? '';
            
            if ($niveauModel->create()) 
            {
                $_SESSION['success'] = "Niveau ajouté avec succès !";
                header('Location: index.php?page=niveaux');
                exit();
            } 
            else 
            {
                $_SESSION['error'] = "Erreur lors de l'ajout du niveau.";
                header('Location: index.php?page=niveaux&action=create');
                exit();
            }
        }
    }
}
