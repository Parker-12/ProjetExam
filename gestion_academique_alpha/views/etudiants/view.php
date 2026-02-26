<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>
            <i class="fas fa-user-graduate"></i> 
            <?= htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']) ?>
        </h1>
        <div>
            <a href="index.php?page=etudiants&action=bulletin&id=<?= $etudiant['id'] ?>" 
               class="btn btn-danger">
                <i class="fas fa-file-pdf"></i> Bulletin PDF
            </a>
            <a href="index.php?page=etudiants" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>
    
  
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informations personnelles</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Matricule:</strong> <?= htmlspecialchars($etudiant['matricule']) ?></p>
                            <p><strong>Nom:</strong> <?= htmlspecialchars($etudiant['nom']) ?></p>
                            <p><strong>Prénom:</strong> <?= htmlspecialchars($etudiant['prenom']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Classe:</strong> <?= htmlspecialchars($etudiant['classe_nom']) ?></p>
                            <p><strong>Niveau:</strong> <?= htmlspecialchars($etudiant['niveau_nom']) ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($etudiant['email']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Performance -->
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> Performance</h5>
                </div>
                <div class="card-body">
                    <?php
                    // Vérifier si l'étudiant a des évaluations
                    $aDesEvaluations = !empty($evaluations);

                    if (!$aDesEvaluations) 
                    {
                        // ✅ Pas d'évaluation → N.E
                        $moyenne_affiche = 'N/A';
                        $statut_affiche = 'N.E';
                        $badge_class = 'bg-secondary';
                        $text_class = 'text-secondary';
                    } 
                    elseif ($moyenne === null)
                    {
                        // ✅ Évaluation(s) mais pas de moyenne calculable → Exclu
                        $moyenne_affiche = 'N/A';
                        $statut_affiche = 'Exclu';
                        $badge_class = 'bg-danger';
                        $text_class = 'text-danger';
                    } 
                    else
                    {
                        // ✅ Moyenne calculable
                        $moyenne_affiche = number_format($moyenne, 2).'/20';
                        if ($moyenne >= 10) 
                        {
                            $statut_affiche = 'Admis';
                            $badge_class = 'bg-success';
                            $text_class = 'text-success';
                        } 
                        elseif ($moyenne >= 5) 
                        {
                            $statut_affiche = 'Ajourné';
                            $badge_class = 'bg-warning';
                            $text_class = 'text-warning';
                        } 
                        else 
                        {
                            $statut_affiche = 'Exclu';
                            $badge_class = 'bg-danger';
                            $text_class = 'text-danger';
                        }
                    }
                    ?>
                    <h1 class="<?= $text_class ?>"><?= $moyenne_affiche ?></h1>
                    <p class="mb-2">Moyenne générale</p>
                    <h4>
                        <span class="badge <?= $badge_class ?>"><?= $statut_affiche ?></span>
                    </h4>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Évaluations -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Historique des évaluations</h5>
                    <a href="index.php?page=evaluations&action=create" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Nouvelle évaluation
                    </a>
                </div>
                <div class="card-body">
                    <?php if (!empty($evaluations)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Module</th>
                                        <th>Type</th>
                                        <th>Note</th>
                                        <th>Commentaire</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($evaluations as $eval): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($eval['date_evaluation'])) ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($eval['module_nom']) ?></strong>
                                            <br>
                                            <small class="text-muted"><?= htmlspecialchars($eval['module_code']) ?></small>
                                        </td>
                                        <td>
                                            <?php 
                                            $badges = 
                                            [
                                                'devoir' => 'bg-primary',
                                                'examen' => 'bg-danger',
                                                'tp' => 'bg-info'
                                            ];
                                            ?>
                                            <span class="badge <?= $badges[$eval['type_evaluation']] ?>">
                                                <?= ucfirst($eval['type_evaluation']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge <?= $eval['note'] >= 10 ? 'bg-success' : 'bg-warning' ?>">
                                                <?= number_format($eval['note'], 2) ?>/20
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($eval['commentaire'] ?? '-') ?></td>
                                        <td>
                                            <a href="index.php?page=evaluations&action=edit&id=<?= $eval['id'] ?>" 
                                               class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="confirmDelete('index.php?page=evaluations&action=delete&id=<?= $eval['id'] ?>')" 
                                                    class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">Aucune évaluation pour cet étudiant</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
