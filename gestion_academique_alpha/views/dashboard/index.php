<div class="container-fluid">
    <h1 class="mb-4"><i class="fas fa-tachometer-alt"></i> Tableau de bord</h1>
    
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card blue">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0"><?= count($niveaux) ?></h3>
                        <p class="mb-0">Niveaux</p>
                    </div>
                    <div>
                        <i class="fas fa-layer-group fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card green">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0"><?= count($classes) ?></h3>
                        <p class="mb-0">Classes</p>
                    </div>
                    <div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card orange">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0"><?= count($etudiants) ?></h3>
                        <p class="mb-0">Étudiants</p>
                    </div>
                    <div>
                        <i class="fas fa-user-graduate fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card red">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0"><?= count($modules) ?></h3>
                        <p class="mb-0">Modules</p>
                    </div>
                    <div>
                        <i class="fas fa-book fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
   
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Répartition des étudiants par statut</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="p-3 bg-success text-white rounded">
                                <h2><?= $admis ?></h2>
                                <p class="mb-0">Admis (≥ 10)</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-warning text-white rounded">
                                <h2><?= $ajournes ?></h2>
                                <p class="mb-0">Ajournés (5-9.99)</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-danger text-white rounded">
                                <h2><?= $exclus ?></h2>
                                <p class="mb-0">Exclus (< 5)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
   
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Statistiques par niveau</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Niveau</th>
                                    <th>Nombre de classes</th>
                                    <th>Nombre d'étudiants</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stats_niveaux as $stat): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($stat['niveau']['nom']) ?></strong></td>
                                    <td>
                                        <span class="badge bg-primary"><?= $stat['nb_classes'] ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?= $stat['nb_etudiants'] ?></span>
                                    </td>
                                    <td>
                                        <a href="index.php?page=etudiants&action=meilleur_niveau&niveau_id=<?= $stat['niveau']['id'] ?>" 
                                           class="btn btn-sm btn-success">
                                           <i class="fas fa-trophy" style="color:white;"></i> Meilleur étudiant

                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
