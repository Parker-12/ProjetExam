<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class></i> Étudiants au-dessus de la moyenne - <?= htmlspecialchars($classe['nom']) ?></h1>
        <a href="index.php?page=classes&action=view&id=<?= $classe['id'] ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
    
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> 
        <strong>Moyenne de la classe:</strong> <?= number_format($moyenne_classe, 2) ?>/20
    </div>
    
    <?php if (!empty($etudiants)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-users"></i> 
                    <?= count($etudiants) ?> étudiant(s) au-dessus de la moyenne
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-success">
                            <tr>
                                <th>Rang</th>
                                <th>Matricule</th>
                                <th>Nom complet</th>
                                <th>Moyenne</th>
                                <th>Écart avec moyenne</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $rang = 1;
                            usort($etudiants, function($a, $b) {
                                return $b['moyenne'] <=> $a['moyenne'];
                            });
                            foreach ($etudiants as $etudiant): 
                                $ecart = $etudiant['moyenne'] - $moyenne_classe;
                            ?>
                            <tr>
                                <td>
                                    <?php if ($rang == 1): ?>
                                        <i class="fas fa-trophy text-warning fa-lg"></i>
                                    <?php else: ?>
                                        <strong><?= $rang ?></strong>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($etudiant['matricule']) ?></td>
                                <td><strong><?= htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']) ?></strong></td>
                                <td>
                                    <span class="badge bg-success">
                                        <?= number_format($etudiant['moyenne'], 2) ?>/20
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        +<?= number_format($ecart, 2) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="index.php?page=etudiants&action=view&id=<?= $etudiant['id'] ?>" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="index.php?page=etudiants&action=bulletin&id=<?= $etudiant['id'] ?>" 
                                       class="btn btn-sm btn-danger">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php 
                            $rang++;
                            endforeach; 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            <i class="fas fa-exclamation-triangle"></i> Aucun étudiant n'a une moyenne supérieure à la moyenne de la classe.
        </div>
    <?php endif; ?>
</div>
