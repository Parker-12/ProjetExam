<?php
require_once 'models/Module.php';

class ModulesController 
{
    
    public function index() 
    {
        $moduleModel = new Module();
        $modules = $moduleModel->getAll();
        
        
        foreach ($modules as &$module) 
        {
            $module['classes'] = $moduleModel->getClasses($module['id']);
        }
        
        include 'views/modules/index.php';
    }
    
    public function create() 
    {
        include 'views/modules/create.php';
    }
    
    public function store() 
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') 
        {
            $moduleModel = new Module();
            $moduleModel->code = strtoupper($_POST['code']);
            $moduleModel->nom = $_POST['nom'];
            $moduleModel->coefficient = $_POST['coefficient'];
            $moduleModel->description = $_POST['description'] ?? '';
            
            if ($moduleModel->create()) 
            {
                $_SESSION['success'] = "Module ajouté avec succès !";
                header('Location: index.php?page=modules');
                exit();
            } 
            else 
            {
                $_SESSION['error'] = "Erreur lors de l'ajout du module.";
                header('Location: index.php?page=modules&action=create');
                exit();
            }
        }
    }
}
