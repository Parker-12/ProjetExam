<?php
// debugger //
/* 
echo '<pre>';
print_r($meilleur);
echo '</pre>';
*/

?>


<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class></i> Meilleur étudiant - <?= htmlspecialchars($niveau['nom']) ?></h1>
        <a href="index.php?page=dashboard" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
    
    <?php if ($meilleur): ?>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-warning shadow-lg">
                    <div class="card-header bg-warning text-white text-center">
                        <h3 class="mb-0">
                            <i class></i> MEILLEUR ÉTUDIANT DU NIVEAU
                        </h3>
                    </div>
                    <div class="card-body text-center p-5">
                        <div class="mb-4">
                            <i class="fas fa-user-circle fa-5x text-warning"></i>
                        </div>
                        
                        <h2 class="mb-3"><?= htmlspecialchars($meilleur['prenom'] . ' ' . $meilleur['nom']) ?></h2>
                        
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="text-muted">Matricule</h6>
                                        <h5><?= htmlspecialchars($meilleur['matricule']) ?></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="text-muted">Classe</h6>
                                        <h5><?= htmlspecialchars($meilleur['classe_nom']) ?></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="text-muted">Moyenne</h6>
                                        <h2 class="text-success"><?= number_format($meilleur['moyenne'], 2) ?>/20</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="index.php?page=etudiants&action=view&id=<?= $meilleur['id'] ?>" 
                               class="btn btn-primary">
                                <i class="fas fa-eye"></i> Voir le profil
                            </a>
                            <a href="index.php?page=etudiants&action=bulletin&id=<?= $meilleur['id'] ?>" 
                               class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Bulletin PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle"></i> Aucun étudiant avec des notes dans ce niveau.
        </div>
    <?php endif; ?>
</div>
