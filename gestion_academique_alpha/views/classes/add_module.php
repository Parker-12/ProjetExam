<div class="container-fluid">
    <h1 class="mb-4">
        <i class="fas fa-book-medical"></i> Ajouter un module à <?= htmlspecialchars($classe['nom']) ?>
    </h1>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Sélectionner un module</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($modules_disponibles)): ?>
                        <form method="POST" action="index.php?page=classes&action=add_module&id=<?= $classe['id'] ?>">
                            <div class="mb-3">
                                <label for="module_id" class="form-label">Module <span class="text-danger">*</span></label>
                                <select class="form-select" id="module_id" name="module_id" required>
                                    <option value="">Sélectionner un module</option>
                                    <?php foreach ($modules_disponibles as $module): ?>
                                        <option value="<?= $module['id'] ?>">
                                            <?= htmlspecialchars($module['code']) ?> - <?= htmlspecialchars($module['nom']) ?> 
                                            (Coef: <?= $module['coefficient'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Ajouter
                                </button>
                                <a href="index.php?page=classes&action=view&id=<?= $classe['id'] ?>" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Tous les modules disponibles ont déjà été ajoutés à cette classe.
                        </div>
                        <a href="index.php?page=classes&action=view&id=<?= $classe['id'] ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
