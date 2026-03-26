<?php ob_start(); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h2 class="card-title mb-0">
                    <i class="fas fa-user-plus"></i> Nouveau Prospect
                </h2>
            </div>

            <div class="card-body">
                <form method="POST" action="/erp-php-mvc/public/prospects/store">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" maxlength="50" required
                                   placeholder="Entrez le nom du prospect">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="prenom" name="prenom" maxlength="50" required
                                   placeholder="Entrez le prénom du prospect">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" maxlength="100" required
                                   placeholder="exemple@email.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="telephone" name="telephone" maxlength="20"
                                   placeholder="+33 1 23 45 67 89">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="entreprise" class="form-label">Entreprise</label>
                        <input type="text" class="form-control" id="entreprise" name="entreprise" maxlength="100"
                               placeholder="Nom de l'entreprise (laisser vide si indépendant)">
                    </div>

                    <div class="mb-3">
                        <label for="adresse" class="form-label">Adresse</label>
                        <textarea class="form-control" id="adresse" name="adresse" rows="3" maxlength="255"
                                  placeholder="Adresse complète du prospect"></textarea>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Créer le prospect
                        </button>
                        <a href="/erp-php-mvc/public/prospects" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>

                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> Les champs marqués d'un <span class="text-danger">*</span> sont obligatoires.
                        </small>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = "Nouveau Prospect";
require_once __DIR__ . '/../layout.php';
?>
