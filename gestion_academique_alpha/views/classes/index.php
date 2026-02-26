<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-users"></i> Gestion des Classes</h1>
        <a href="index.php?page=classes&action=create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter une classe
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
            <h5 class="mb-0"><i class="fas fa-list"></i> Liste des classes</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Niveau</th>
                            <th>Capacité</th>
                            <th>Étudiants</th>
                            <th>Moyenne</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($classes as $classe): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($classe['nom']) ?></strong></td>
                            <td><span class="badge bg-info"><?= htmlspecialchars($classe['niveau_nom']) ?></span></td>
                            <td><?= $classe['capacite'] ?></td>
                            <td>
                                <span class="badge bg-primary"><?= $classe['nb_etudiants'] ?></span>
                            </td>
                            <td>
                                <?php if ($classe['moyenne_generale'] > 0): ?>
                                    <span class="badge <?= $classe['moyenne_generale'] >= 10 ? 'bg-success' : 'bg-warning' ?>">
                                        <?= number_format($classe['moyenne_generale'], 2) ?>/20
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?page=classes&action=view&id=<?= $classe['id'] ?>" 
                                   class="btn btn-sm btn-info" title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="index.php?page=etudiants&action=meilleur_classe&classe_id=<?= $classe['id'] ?>" 
                                   class="btn btn-sm btn-success" title="Meilleur étudiant">
                                    <i class="fas fa-trophy"></i>
                                </a>
                                <a href="index.php?page=classes&action=add_module&id=<?= $classe['id'] ?>" 
                                   class="btn btn-sm btn-warning" title="Ajouter module">
                                    <i class="fas fa-book-medical"></i>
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
