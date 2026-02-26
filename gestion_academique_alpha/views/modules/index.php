<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-book"></i> Gestion des Modules</h1>
        <a href="index.php?page=modules&action=create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un module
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
            <h5 class="mb-0"><i class="fas fa-list"></i> Liste des modules </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Nom</th>
                            <th>Coefficient</th>
                            <th>Description</th>
                            <th>Classes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($modules as $module): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($module['code']) ?></span></td>
                            <td><strong><?= htmlspecialchars($module['nom']) ?></strong></td>
                            <td><span class="badge bg-primary"><?= $module['coefficient'] ?></span></td>
                            <td><?= htmlspecialchars(substr($module['description'], 0, 50)) ?><?= strlen($module['description']) > 50 ? '...' : '' ?></td>
                            <td>
                                <?php if (!empty($module['classes'])): ?>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php foreach ($module['classes'] as $classe): ?>
                                            <span class="badge bg-info" title="<?= htmlspecialchars($classe['niveau_nom']) ?>">
                                                <?= htmlspecialchars($classe['nom']) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted"><em>Aucune</em></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
