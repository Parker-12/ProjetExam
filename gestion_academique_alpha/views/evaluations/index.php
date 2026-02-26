<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-chart-line"></i> Gestion des Évaluations</h1>
        <a href="index.php?page=evaluations&action=create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter une évaluation
        </a>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $_SESSION['error'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list"></i> Liste des évaluations</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Étudiant</th>
                            <th>Classe</th>
                            <th>Module</th>
                            <th>Type</th>
                            <th>Note</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($evaluations as $eval): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($eval['date_evaluation'])) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($eval['etudiant_prenom'] . ' ' . $eval['etudiant_nom']) ?></strong>
                                <br>
                                <small class="text-muted"><?= htmlspecialchars($eval['matricule']) ?></small>
                            </td>
                            <td><span class="badge bg-info"><?= htmlspecialchars($eval['classe_nom']) ?></span></td>
                            <td>
                                <?= htmlspecialchars($eval['module_nom']) ?>
                                <br>
                                <small class="text-muted"><?= htmlspecialchars($eval['module_code']) ?></small>
                            </td>
                            <td>
                                <?php 
                                $badges = [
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
        </div>
    </div>
</div>
