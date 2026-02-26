<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-layer-group"></i> Gestion des Niveaux</h1>
        <a href="index.php?page=niveaux&action=create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un niveau
        </a>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <div class="row">
        <?php foreach ($niveaux_avec_classes as $data): ?>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-graduation-cap"></i> 
                        <?= htmlspecialchars($data['niveau']['nom']) ?>
                        <?php if ($data['has_no_classes']): ?>
                            <span class="badge bg-warning text-dark">Aucune classe</span>
                        <?php endif; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($data['niveau']['description'])): ?>
                        <p class="text-muted"><?= htmlspecialchars($data['niveau']['description']) ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($data['classes'])): ?>
                        <h6>Classes :</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($data['classes'] as $classe): ?>
                                <a href="index.php?page=classes&action=view&id=<?= $classe['id'] ?>" 
                                   class="badge bg-primary text-decoration-none p-2">
                                    <?= htmlspecialchars($classe['nom']) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted"><em>Aucune classe pour ce niveau</em></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
