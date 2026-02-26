<div class="container-fluid">
    <h1 class="mb-4"><i class="fas fa-plus"></i> Ajouter un niveau</h1>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informations du niveau</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?page=niveaux&action=store">
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom du niveau <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" required 
                                   placeholder="Ex: Licence 4">
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" 
                                      placeholder="Description du niveau (optionnel)"></textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer
                            </button>
                            <a href="index.php?page=niveaux" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
