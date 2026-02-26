<div class="container-fluid">
    <h1 class="mb-4"><i class="fas fa-plus"></i> Ajouter un module</h1>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informations du module</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?page=modules&action=store">
                        <div class="mb-3">
                            <label for="code" class="form-label">Code du module <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" name="code" required 
                                   placeholder="Ex: PHP01, WEB02">
                        </div>
                        
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom du module <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" required 
                                   placeholder="Ex: Programmation Web PHP">
                        </div>
                        
                        <div class="mb-3">
                            <label for="coefficient" class="form-label">Coefficient <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="coefficient" name="coefficient" 
                                   required min="1" max="10" value="1">
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" 
                                      placeholder="Description du module (optionnel)"></textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer
                            </button>
                            <a href="index.php?page=modules" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
