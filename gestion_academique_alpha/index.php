<?php
session_start();

define('BASE_URL', '/gestion_academique/');
define('ASSETS_URL', BASE_URL . 'assets/');


$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';


if ($page == 'etudiants' && $action == 'bulletin' && isset($_GET['id'])) 
{
    require_once 'controllers/EtudiantsController.php';
    $controller = new EtudiantsController();
    $controller->bulletin($_GET['id']);
    exit();
}


include_once 'views/layouts/header.php';

switch ($page) 
{
    case 'dashboard':
        include_once 'controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;
        
    case 'niveaux':
        include_once 'controllers/NiveauxController.php';
        $controller = new NiveauxController();
        if ($action == 'create') 
        {
            $controller->create();
        } 
        elseif ($action == 'store') 
        {
            $controller->store();
        } 
        else 
        {
            $controller->index();
        }
        break;
        
    case 'classes':
        include_once 'controllers/ClassesController.php';
        $controller = new ClassesController();
        if ($action == 'create') 
        {
            $controller->create();
        } 
        elseif ($action == 'store') 
        {
            $controller->store();
        } 
        elseif ($action == 'view' && isset($_GET['id'])) 
        {
            $controller->view($_GET['id']);
        } 
        elseif ($action == 'add_module' && isset($_GET['id']))
        {
            $controller->addModule($_GET['id']);
        } 
        else 
        {
            $controller->index();
        }
        break;
        
    case 'etudiants':
        include_once 'controllers/EtudiantsController.php';
        $controller = new EtudiantsController();
        if ($action == 'create') 
        {
            $controller->create();
        } 
        elseif ($action == 'store') 
        {
            $controller->store();
        } 
        elseif ($action == 'view' && isset($_GET['id'])) 
        {
            $controller->view($_GET['id']);
        } 
        elseif ($action == 'bulletin' && isset($_GET['id'])) 
        {
            $controller->bulletin($_GET['id']);
        } 
        elseif ($action == 'meilleur_classe' && isset($_GET['classe_id'])) 
        {
            $controller->meilleurClasse($_GET['classe_id']);
        } 
        elseif ($action == 'meilleur_niveau' && isset($_GET['niveau_id'])) 
        {
            $controller->meilleurNiveau($_GET['niveau_id']);
        } 
        elseif ($action == 'superieurs_classe' && isset($_GET['classe_id'])) 
        {
            $controller->superieursClasse($_GET['classe_id']);
        } 
        else 
        {
            $controller->index();
        }
        break;
        
    case 'modules':
        include_once 'controllers/ModulesController.php';
        $controller = new ModulesController();
        if ($action == 'create') 
        {
            $controller->create();
        } 
        elseif ($action == 'store') 
        {
            $controller->store();
        } 
        else 
        {
            $controller->index();
        }
        break;
        
    case 'evaluations':
        include_once 'controllers/EvaluationsController.php';
        $controller = new EvaluationsController();
        if ($action == 'create') 
        {
            $controller->create();
        } 
        elseif ($action == 'store') 
        {
            $controller->store();
        } 
        elseif ($action == 'edit' && isset($_GET['id'])) 
        {
            $controller->edit($_GET['id']);
        } 
        elseif ($action == 'update' && isset($_GET['id'])) 
        {
            $controller->update($_GET['id']);
        } 
        elseif ($action == 'delete' && isset($_GET['id'])) 
        {
            $controller->delete($_GET['id']);
        } 
        else 
        {
            $controller->index();
        }
        break;
        
    default:
        include_once 'controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;
}


include_once 'views/layouts/footer.php';
