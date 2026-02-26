<div class="container-fluid">
    <h1 class="mb-4"><i class="fas fa-plus"></i> Ajouter une classe</h1>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informations de la classe</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?page=classes&action=store">
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom de la classe <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" required 
                                   placeholder="Ex: GL, IAGE, CYBER">
                        </div>
                        
                        <div class="mb-3">
                            <label for="niveau_id" class="form-label">Niveau <span class="text-danger">*</span></label>
                            <select class="form-select" id="niveau_id" name="niveau_id" required>
                                <option value="">Sélectionner un niveau</option>
                                <?php foreach ($niveaux as $niveau): ?>
                                    <option value="<?= $niveau['id'] ?>">
                                        <?= htmlspecialchars($niveau['nom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="capacite" class="form-label">Capacité</label>
                            <input type="number" class="form-control" id="capacite" name="capacite" 
                                   value="50" min="1" placeholder="Nombre maximum d'étudiants">
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer
                            </button>
                            <a href="index.php?page=classes" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
