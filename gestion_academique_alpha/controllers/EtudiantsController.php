<?php
declare(strict_types=1);

require_once 'models/Etudiant.php';
require_once 'models/Classe.php';
require_once 'models/Niveau.php';
require_once 'lib/fpdf/fpdf.php';


class EtudiantsController
{
  
    public function index(): void
    {
        $etudiantModel = new Etudiant();
        $etudiants = $etudiantModel->getAll();

        foreach ($etudiants as $key => $etudiant) 
        {
            $moyenne = $etudiantModel->getMoyenne((int)$etudiant['id']);

            if ($moyenne === null) 
            {
                $etudiants[$key]['moyenne'] = null;
                $etudiants[$key]['statut'] = 'N.E';
            }
            else 
            {
                $etudiants[$key]['moyenne'] = $moyenne;
                $etudiants[$key]['statut'] = $etudiantModel->getStatut((int)$etudiant['id']);
            }
        }

        include 'views/etudiants/index.php';
    }

    
    public function create(): void
    {
        $classeModel = new Classe();
        $classes = $classeModel->getAll();

        include 'views/etudiants/create.php';
    }

    
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') 
        {
            header('Location: index.php?page=etudiants&action=create');
            exit();
        }

        $etudiantModel = new Etudiant();

        $etudiantModel->matricule = trim($_POST['matricule']);
        $etudiantModel->nom = strtoupper(trim($_POST['nom']));
        $etudiantModel->prenom = ucfirst(trim($_POST['prenom']));
        $etudiantModel->date_naissance = $_POST['date_naissance'];
        $etudiantModel->email = trim($_POST['email']);
        $etudiantModel->telephone = trim($_POST['telephone']);
        $etudiantModel->classe_id = (int)$_POST['classe_id'];
        $etudiantModel->photo = 'default.jpg';

        if ($etudiantModel->create()) 
        {
            $_SESSION['success'] = "Étudiant inscrit avec succès !";
            header('Location: index.php?page=etudiants');
            exit();
        } 
        else 
        {
            $_SESSION['error'] = "Erreur lors de l'inscription.";
            header('Location: index.php?page=etudiants&action=create');
            exit();
        }
    }

    
    public function view(int $id): void
    {
        $etudiantModel = new Etudiant();

        $etudiant = $etudiantModel->getById($id);
        $evaluations = $etudiantModel->getEvaluations($id);
        $moyenne = $etudiantModel->getMoyenne($id);
        $statut = ($moyenne === null) ? 'N.E' : $etudiantModel->getStatut($id);

        include 'views/etudiants/view.php';
    }

    
    public function meilleurClasse(int $classe_id): void
    {
        $etudiantModel = new Etudiant();
        $classeModel = new Classe();

        $classe = $classeModel->getById($classe_id);
        $meilleur = $etudiantModel->getMeilleurEtudiantClasse($classe_id);

        include 'views/etudiants/meilleur_classe.php';
    }

   
    public function meilleurNiveau(int $niveau_id): void
    {
        $etudiantModel = new Etudiant();
        $niveauModel = new Niveau();

        $niveau = $niveauModel->getById($niveau_id);
        $meilleur = $etudiantModel->getMeilleurEtudiantNiveau($niveau_id);

        include 'views/etudiants/meilleur_niveau.php';
    }

    
    public function superieursClasse(int $classe_id): void
    {
        $etudiantModel = new Etudiant();
        $classeModel = new Classe();

        $classe = $classeModel->getById($classe_id);
        $etudiants = $etudiantModel->getEtudiantsSuperieursClasse($classe_id);
        $moyenne_classe = $classeModel->getMoyenneGenerale($classe_id);

        include 'views/etudiants/superieurs_classe.php';
    }


    public function bulletin(int $id): void
    {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        $etudiantModel = new Etudiant();

        $etudiant = $etudiantModel->getById($id);
        $evaluations = $etudiantModel->getEvaluations($id);
        $moyenne = $etudiantModel->getMoyenne($id);
        $statut = ($moyenne === null) ? 'Non évalué' : $etudiantModel->getStatut($id);

        
        $notes_par_module = [];
        foreach ($evaluations as $eval) 
        {
            if ($eval['type_evaluation'] === 'tp') continue;

            $module_id = $eval['module_id'];
            if (!isset($notes_par_module[$module_id])) 
            {
                $notes_par_module[$module_id] = 
                [
                    'module' => $eval['module_nom'],
                    'code' => $eval['module_code'],
                    'coefficient' => $eval['coefficient'],
                    'notes' => []
                ];
            }
            $notes_par_module[$module_id]['notes'][] = $eval['note'];
        }

        
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(true, 20);


        $pdf->SetFont('Arial','B',10);
        $pdf->Cell(0,8,'INSTITUT SUPERIEUR D\'INFORMATIQUE',0,1,'L');
        $pdf->SetFont('Arial','',11);
        $annee_courante = (int)date('Y');
        $annee_precedente = $annee_courante - 1;
        $pdf->Cell(0,6,'Annee academique : '.$annee_precedente.'-'.$annee_courante,0,1,'L');
        $pdf->Ln(5);

        
        $pdf->Ln(10);
        $pdf->SetFont('Arial','B',14);
        $pdf->SetTextColor(0,0,128);
        $pdf->Cell(0,12,'BULLETIN DE NOTES',0,1,'C');
        $pdf->Cell(0,6,'Semestre 2',0,1,'C');
        $pdf->SetTextColor(0,0,0);
        $pdf->Ln(16);

        
        $pdf->SetFont('Arial','',12);
        $pdf->Cell(0,8,'Matricule : '.$etudiant['matricule'],0,1,'L');
        $pdf->Cell(0,8,'Nom et Prenom : '.$etudiant['nom'].' '.$etudiant['prenom'],0,1,'L');
        $pdf->Ln(-16);
        $pdf->Cell(0,8,'Classe : '.$etudiant['classe_nom'],0,1,'R');
        $pdf->Cell(0,8,'Niveau : '.$etudiant['niveau_nom'],0,1,'R');

        
        $pdf->Ln(20);
        $pdf->SetFont('Arial','B',12);
        $pdf->SetFillColor(230,230,230);
        $pdf->Cell(80,10,'Module',1,0,'C',true);
        $pdf->Cell(30,10,'Coefficient',1,0,'C',true);
        $pdf->Cell(40,10,'Moyenne /20',1,1,'C',true);
        $pdf->SetFont('Arial','',12);

        foreach ($notes_par_module as $module) 
        {
            $moy_module = round(array_sum($module['notes']) / count($module['notes']), 2);
            $pdf->Cell(80,10,$module['module'],1,0,'C');
            $pdf->Cell(30,10,(string)$module['coefficient'],1,0,'C');
            $pdf->Cell(40,10,(string)$moy_module,1,1,'C');
        }

        
        $pdf->Ln(20);
        $pdf->SetFont('Arial','B',13);
        $pdf->Cell(0,10,'Moyenne Generale : '.($moyenne ?? 'Non évaluée').' /20',0,1,'R');
        $pdf->Cell(0,10,'Decision : '.$statut,0,1,'R');

        
        $pdf->Ln(40);
        $pdf->SetFont('Arial','',10);
        $pdf->Cell(0,8,'Fait a Dakar, le '.date('d/m/Y'),0,1,'L');
        $pdf->Cell(0,8,'Signature et Cachet',0,1,'L');
        $pdf->Ln(-16);
        $pdf->Cell(0,8,'Directrice des Etudes',0,1,'R');
        $pdf->Cell(0,6,'Assaitou Diaby GASSAMA',0,1,'R');

        
        $pdf->Output('D', 'Bulletin_'.$etudiant['matricule'].'.pdf');
    }
}