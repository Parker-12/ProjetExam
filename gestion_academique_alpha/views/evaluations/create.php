<div class="container-fluid">
    <h1 class="mb-4"><i class="fas fa-plus"></i> Ajouter une évaluation</h1>
    
    <div class="row">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informations de l'évaluation</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?page=evaluations&action=store">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="etudiant_id" class="form-label">Étudiant <span class="text-danger">*</span></label>
                                <select class="form-select" id="etudiant_id" name="etudiant_id" required>
                                    <option value="">Sélectionner un étudiant</option>
                                    <?php foreach ($etudiants as $etudiant): ?>
                                        <option value="<?= $etudiant['id'] ?>">
                                            <?= htmlspecialchars($etudiant['matricule']) ?> - 
                                            <?= htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']) ?> 
                                            (<?= htmlspecialchars($etudiant['classe_nom']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="module_id" class="form-label">Module <span class="text-danger">*</span></label>
                                <select class="form-select" id="module_id" name="module_id" required>
                                    <option value="">Sélectionner un module</option>
                                    <?php foreach ($modules as $module): ?>
                                        <option value="<?= $module['id'] ?>">
                                            <?= htmlspecialchars($module['code']) ?> - <?= htmlspecialchars($module['nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="type_evaluation" class="form-label">Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="type_evaluation" name="type_evaluation" required>
                                    <option value="">Sélectionner un type</option>
                                    <option value="devoir">Devoir</option>
                                    <option value="examen">Examen</option>
                                    <option value="tp">TP</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="note" class="form-label">Note /20 <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="note" name="note" 
                                       required min="0" max="20" step="0.01" placeholder="Ex: 15.5">
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="date_evaluation" class="form-label">Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="date_evaluation" name="date_evaluation" 
                                       required value="<?= date('Y-m-d') ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="commentaire" class="form-label">Commentaire</label>
                            <textarea class="form-control" id="commentaire" name="commentaire" rows="2" 
                                      placeholder="Commentaire sur l'évaluation (optionnel)"></textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer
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
