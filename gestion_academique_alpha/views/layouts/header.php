<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Académique - L2 GL 2026</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body>

<nav class="navbar navbar-dark fixed-top px-4">
    <div class="d-flex align-items-center">
        <a href="index.php?page=dashboard" class="text-decoration-none">
            <h4 class="mb-0 text-white">
                <i class="fas fa-graduation-cap"></i> ISI
            </h4>
        </a>
    </div>
</nav>


    <div class="container-fluid">
        <div class="row">
            
            <nav class="col-md-2 d-md-block sidebar">
                <div class="sidebar-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?= (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'active' : '' ?>" 
                               href="index.php?page=dashboard">
                                <i class="fas fa-tachometer-alt"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'niveaux') ? 'active' : '' ?>" 
                               href="index.php?page=niveaux">
                                <i class="fas fa-layer-group"></i> Niveaux
                            </a>
                        </li>
                         <li class="nav-item">
                            <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'classes') ? 'active' : '' ?>" 
                               href="index.php?page=classes">
                                <i class="fas fa-users"></i> Classes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'etudiants') ? 'active' : '' ?>" 
                               href="index.php?page=etudiants">
                                <i class="fas fa-user-graduate"></i> Étudiants
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'modules') ? 'active' : '' ?>" 
                               href="index.php?page=modules">
                                <i class="fas fa-book"></i> Modules
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'evaluations') ? 'active' : '' ?>" 
                               href="index.php?page=evaluations">
                                <i class="fas fa-chart-line"></i> Évaluations
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

        
            <main role="main" class="col-md-10 ml-sm-auto px-4" style="margin-top: 70px;">
