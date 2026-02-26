<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-user-graduate"></i> Gestion des Étudiants</h1>
        <a href="index.php?page=etudiants&action=create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Inscrire un étudiant
        </a>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list"></i> Liste des étudiants </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Matricule</th>
                            <th>Nom complet</th>
                            <th>Email</th>
                            <th>Classe</th>
                            <th>Niveau</th>
                            <th>Moyenne</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($etudiants as $etudiant): ?>
                            <?php
                               
                                if (!isset($etudiant['moyenne']) || $etudiant['moyenne'] === null || $etudiant['moyenne'] == 0) 
                                {
                                    $etudiant['statut'] = "N.E";
                                } 
                                elseif ($etudiant['moyenne'] >= 10) 
                                {
                                    $etudiant['statut'] = "Admis";
                                } 
                                elseif ($etudiant['moyenne'] >= 5)
                                {
                                    $etudiant['statut'] = "Ajourné";
                                } 
                                else 
                                {
                                    $etudiant['statut'] = "Exclu";
                                }

                               
                                $badgeClass = '';
                                if ($etudiant['statut'] == 'Admis') $badgeClass = 'bg-success';
                                elseif ($etudiant['statut'] == 'Ajourné') $badgeClass = 'bg-warning';
                                elseif ($etudiant['statut'] == 'Exclu') $badgeClass = 'bg-danger';
                                else $badgeClass = 'bg-secondary'; 
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($etudiant['matricule']) ?></strong></td>
                                <td><?= htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']) ?></td>
                                <td><?= htmlspecialchars($etudiant['email']) ?></td>
                                <td><span class="badge bg-primary"><?= htmlspecialchars($etudiant['classe_nom']) ?></span></td>
                                <td><span class="badge bg-info"><?= htmlspecialchars($etudiant['niveau_nom']) ?></span></td>
                                <td>
                                    <?php if (isset($etudiant['moyenne']) && $etudiant['moyenne'] > 0): ?>
                                        <span class="badge <?= $etudiant['moyenne'] >= 10 ? 'bg-success' : ($etudiant['moyenne'] >= 5 ? 'bg-warning' : 'bg-danger') ?>">
                                            <?= number_format($etudiant['moyenne'], 2) ?>/20
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= $badgeClass ?>">
                                        <?= htmlspecialchars($etudiant['statut']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="index.php?page=etudiants&action=view&id=<?= $etudiant['id'] ?>" 
                                       class="btn btn-sm btn-info" title="Détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="index.php?page=etudiants&action=bulletin&id=<?= $etudiant['id'] ?>" 
                                       class="btn btn-sm btn-danger" title="Bulletin PDF">
                                        <i class="fas fa-file-pdf"></i>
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
