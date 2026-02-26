<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-users-class"></i> <?= htmlspecialchars($classe['nom']) ?> - <?= htmlspecialchars($classe['niveau_nom']) ?></h1>
        <a href="index.php?page=classes" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <!-- Statistiques de la classe -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-primary"><?= count($etudiants) ?></h3>
                    <p class="mb-0">Étudiants</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-info"><?= count($modules) ?></h3>
                    <p class="mb-0">Modules</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <?php
                        // Logique moyenne générale de la classe
                        if (!isset($moyenne_generale) || $moyenne_generale === null || $moyenne_generale == 0) {
                            $classe_statut = "N.E";
                            $classe_badge = "bg-secondary";
                            $display_moyenne = "N/A";
                        } elseif ($moyenne_generale >= 10) {
                            $classe_statut = "Admis";
                            $classe_badge = "bg-success";
                            $display_moyenne = number_format($moyenne_generale, 2);
                        } elseif ($moyenne_generale >= 5) {
                            $classe_statut = "Ajourné";
                            $classe_badge = "bg-warning";
                            $display_moyenne = number_format($moyenne_generale, 2);
                        } else {
                            $classe_statut = "Exclu";
                            $classe_badge = "bg-danger";
                            $display_moyenne = number_format($moyenne_generale, 2);
                        }
                    ?>
                    <h3 class="<?= $classe_badge != 'bg-secondary' ? ($classe_statut == 'Admis' ? 'text-success' : ($classe_statut == 'Ajourné' ? 'text-warning' : 'text-danger')) : 'text-secondary' ?>">
                        <?= $display_moyenne ?>
                    </h3>
                    <p class="mb-0">Moyenne générale</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-secondary"><?= $classe['capacite'] ?></h3>
                    <p class="mb-0">Capacité</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modules de la classe -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-book"></i> Modules</h5>
                    <a href="index.php?page=classes&action=add_module&id=<?= $classe['id'] ?>" 
                       class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Ajouter un module
                    </a>
                </div>
                <div class="card-body">
                    <?php if (!empty($modules)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Nom</th>
                                        <th>Coefficient</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($modules as $module): ?>
                                    <tr>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($module['code']) ?></span></td>
                                        <td><?= htmlspecialchars($module['nom']) ?></td>
                                        <td><?= $module['coefficient'] ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">Aucun module pour cette classe</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Étudiants de la classe -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-user-graduate"></i> Étudiants</h5>
                    <div>
                        <a href="index.php?page=etudiants&action=superieurs_classe&classe_id=<?= $classe['id'] ?>" 
                           class="btn btn-sm btn-success">
                            <i class="fas fa-star"></i> Étudiants au-dessus de la moyenne
                        </a>
                        <a href="index.php?page=etudiants&action=meilleur_classe&classe_id=<?= $classe['id'] ?>" 
                           class="btn btn-sm btn-warning">
                            <i class="fas fa-trophy"></i> Meilleur étudiant
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (!empty($etudiants)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Matricule</th>
                                        <th>Nom complet</th>
                                        <th>Moyenne</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($etudiants as $etudiant): ?>
                                    <?php
                                        // Calcul du statut de l'étudiant
                                        if (!isset($etudiant['moyenne']) || $etudiant['moyenne'] === null || $etudiant['moyenne'] == 0) {
                                            $etudiant_statut = "N.E";
                                            $badgeClass = "bg-secondary";
                                        } elseif ($etudiant['moyenne'] >= 10) {
                                            $etudiant_statut = "Admis";
                                            $badgeClass = "bg-success";
                                        } elseif ($etudiant['moyenne'] >= 5) {
                                            $etudiant_statut = "Ajourné";
                                            $badgeClass = "bg-warning";
                                        } else {
                                            $etudiant_statut = "Exclu";
                                            $badgeClass = "bg-danger";
                                        }
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($etudiant['matricule']) ?></td>
                                        <td><?= htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']) ?></td>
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
                                                <?= $etudiant_statut ?>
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
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">Aucun étudiant inscrit dans cette classe</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
