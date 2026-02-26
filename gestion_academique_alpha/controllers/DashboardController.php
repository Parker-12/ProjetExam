<?php
require_once 'models/Niveau.php';
require_once 'models/Classe.php';
require_once 'models/Etudiant.php';
require_once 'models/Module.php';
require_once 'models/Evaluation.php';

class DashboardController 
{
    
    public function index() 
    {

        $niveauModel = new Niveau();
        $classeModel = new Classe();
        $etudiantModel = new Etudiant();
        $moduleModel = new Module();
        $evaluationModel = new Evaluation();

      
      

        $niveaux = $niveauModel->getAll();
        $classes = $classeModel->getAll();
        $etudiants = $etudiantModel->getAll();    
        $modules = $moduleModel->getAll();

       

        $admis = 0;
        $ajournes = 0;
        $exclus = 0;
        $ne = 0; 

        foreach ($etudiants as $etudiant) 
        {

            
            $evaluations = $evaluationModel->getByEtudiant($etudiant['id']);

            if (empty($evaluations))
            {
               
                $ne++;
                continue;
            }

          
            $statut = $etudiantModel->getStatut($etudiant['id']);

            if ($statut === 'Admis') 
            {
                $admis++;
            } 
            elseif ($statut === 'Ajourné') 
            {
                $ajournes++;
            } 
            elseif ($statut === 'Exclu') 
            {
                $exclus++;
            }
        }

        
        $stats_niveaux = [];

        foreach ($niveaux as $niveau) 
        {

            $nb_etudiants = $niveauModel->countEtudiantsByNiveau($niveau['id']);
            $classes_niveau = $classeModel->getByNiveau($niveau['id']);

            $stats_niveaux[] = 
            [
                'niveau' => $niveau,
                'nb_classes' => count($classes_niveau),
                'nb_etudiants' => $nb_etudiants
            ];
        }

       

        include 'views/dashboard/index.php';
    }
}
