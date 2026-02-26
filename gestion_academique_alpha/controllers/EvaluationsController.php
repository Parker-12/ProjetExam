<?php
require_once 'models/Evaluation.php';
require_once 'models/Etudiant.php';
require_once 'models/Module.php';

class EvaluationsController 
{
    
    public function index() 
    {
        $evaluationModel = new Evaluation();
        $evaluations = $evaluationModel->getAll();
        
        include 'views/evaluations/index.php';
    }
    
    public function create() 
    {
        $etudiantModel = new Etudiant();
        $moduleModel = new Module();
        
        $etudiants = $etudiantModel->getAll();
        $modules = $moduleModel->getAll();
        
        include 'views/evaluations/create.php';
    }
    
    public function store() 
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') 
        {
            $evaluationModel = new Evaluation();
            $evaluationModel->etudiant_id = $_POST['etudiant_id'];
            $evaluationModel->module_id = $_POST['module_id'];
            $evaluationModel->type_evaluation = $_POST['type_evaluation'];
            $evaluationModel->note = $_POST['note'];
            $evaluationModel->date_evaluation = $_POST['date_evaluation'];
            $evaluationModel->commentaire = $_POST['commentaire'] ?? '';
            
            if ($evaluationModel->create()) 
            {
                $_SESSION['success'] = "Évaluation enregistrée avec succès !";
                header('Location: index.php?page=evaluations');
                exit();
            } 
            else 
            {
                $_SESSION['error'] = "Erreur lors de l'enregistrement.";
                header('Location: index.php?page=evaluations&action=create');
                exit();
            }
        }
    }
    
    public function edit($id) 
    {
        $evaluationModel = new Evaluation();
        $etudiantModel = new Etudiant();
        $moduleModel = new Module();
        
        $evaluation = $evaluationModel->getById($id);
        $etudiants = $etudiantModel->getAll();
        $modules = $moduleModel->getAll();
        
        include 'views/evaluations/edit.php';
    }
    
    public function update($id) 
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') 
        {
            $evaluationModel = new Evaluation();
            $evaluationModel->type_evaluation = $_POST['type_evaluation'];
            $evaluationModel->note = $_POST['note'];
            $evaluationModel->date_evaluation = $_POST['date_evaluation'];
            $evaluationModel->commentaire = $_POST['commentaire'] ?? '';
            
            if ($evaluationModel->update($id)) 
            {
                $_SESSION['success'] = "Évaluation modifiée avec succès !";
                header('Location: index.php?page=evaluations');
                exit();
            } 
            else
            {
                $_SESSION['error'] = "Erreur lors de la modification.";
                header('Location: index.php?page=evaluations&action=edit&id=' . $id);
                exit();
            }
        }
    }
    
    public function delete($id) 
    {
        $evaluationModel = new Evaluation();
        
        if ($evaluationModel->delete($id)) 
        {
            $_SESSION['success'] = "Évaluation supprimée avec succès !";
        } 
        else 
        {
            $_SESSION['error'] = "Erreur lors de la suppression.";
        }
        
        header('Location: index.php?page=evaluations');
        exit();
    }
}
