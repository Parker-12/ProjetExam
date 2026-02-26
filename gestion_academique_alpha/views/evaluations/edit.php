<div class="container-fluid">
    <h1 class="mb-4"><i class="fas fa-edit"></i> Modifier l'évaluation</h1>
    
    <div class="row">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        Évaluation de <?= htmlspecialchars($evaluation['etudiant_prenom'] . ' ' . $evaluation['etudiant_nom']) ?> 
                        - <?= htmlspecialchars($evaluation['module_nom']) ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?page=evaluations&action=update&id=<?= $evaluation['id'] ?>">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Étudiant</label>
                                <input type="text" class="form-control" readonly 
                                       value="<?= htmlspecialchars($evaluation['matricule']) ?> - <?= htmlspecialchars($evaluation['etudiant_prenom'] . ' ' . $evaluation['etudiant_nom']) ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Module</label>
                                <input type="text" class="form-control" readonly 
                                       value="<?= htmlspecialchars($evaluation['module_code']) ?> - <?= htmlspecialchars($evaluation['module_nom']) ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="type_evaluation" class="form-label">Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="type_evaluation" name="type_evaluation" required>
                                    <option value="devoir" <?= $evaluation['type_evaluation'] == 'devoir' ? 'selected' : '' ?>>Devoir</option>
                                    <option value="examen" <?= $evaluation['type_evaluation'] == 'examen' ? 'selected' : '' ?>>Examen</option>
                                    <option value="tp" <?= $evaluation['type_evaluation'] == 'tp' ? 'selected' : '' ?>>TP</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="note" class="form-label">Note /20 <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="note" name="note" 
                                       required min="0" max="20" step="0.01" 
                                       value="<?= $evaluation['note'] ?>">
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="date_evaluation" class="form-label">Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="date_evaluation" name="date_evaluation" 
                                       required value="<?= $evaluation['date_evaluation'] ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="commentaire" class="form-label">Commentaire</label>
                            <textarea class="form-control" id="commentaire" name="commentaire" rows="2"><?= htmlspecialchars($evaluation['commentaire'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Modifier
                            </button>
                            <a href="index.php?page=evaluations" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
