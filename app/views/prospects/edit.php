<?php ob_start(); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h2 class="card-title mb-0">
                    <i class="fas fa-edit"></i> Modifier le Prospect
                </h2>
            </div>

            <div class="card-body">
                <form method="POST" action="/erp-php-mvc/public/prospects/update/<?php echo $prospect['id_prospect']; ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom"
                                   value="<?php echo htmlspecialchars($prospect['nom']); ?>" maxlength="50" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="prenom" name="prenom"
                                   value="<?php echo htmlspecialchars($prospect['prenom']); ?>" maxlength="50" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?php echo htmlspecialchars($prospect['email']); ?>" maxlength="100" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="telephone" name="telephone"
                                   value="<?php echo htmlspecialchars($prospect['telephone']); ?>" maxlength="20">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="entreprise" class="form-label">Entreprise</label>
                        <input type="text" class="form-control" id="entreprise" name="entreprise"
                               value="<?php echo htmlspecialchars($prospect['entreprise']); ?>" maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label for="adresse" class="form-label">Adresse</label>
                        <textarea class="form-control" id="adresse" name="adresse" rows="3" maxlength="255"><?php echo htmlspecialchars($prospect['adresse']); ?></textarea>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Modifier le prospect
                        </button>
                        <a href="/erp-php-mvc/public/prospects" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = "Modifier le Prospect";
require_once __DIR__ . '/../layout.php';
?>
