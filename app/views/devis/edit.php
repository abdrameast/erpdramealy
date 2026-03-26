<?php ob_start(); ?>
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h2 class="card-title mb-0">
                    <i class="fas fa-edit"></i> Modifier le Devis #<?php echo htmlspecialchars($devis['id_devis']); ?>
                </h2>
            </div>

            <div class="card-body">
                <form method="POST" action="/erp-php-mvc/public/devis/update/<?php echo $devis['id_devis']; ?>" id="formDevis">

                    <!-- Informations principales -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="intitule" class="form-label">
                                Intitulé du devis <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="intitule" name="intitule"
                                   value="<?php echo htmlspecialchars($devis['intitule']); ?>"
                                   maxlength="255" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="date_validite" class="form-label">
                                Date de validité <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control" id="date_validite" name="date_validite"
                                   value="<?php echo htmlspecialchars($devis['date_validite']); ?>" required>
                        </div>
                    </div>

                    <!-- Montants -->
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="montant_ht" class="form-label">
                                Montant HT (€) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="montant_ht" name="montant_ht"
                                   value="<?php echo htmlspecialchars($devis['montant_ht']); ?>"
                                   step="0.01" min="0" required onchange="calculerTTC()">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="tva" class="form-label">
                                TVA (%) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="tva" name="tva"
                                   value="<?php echo htmlspecialchars($devis['tva']); ?>"
                                   step="0.01" min="0" required onchange="calculerTTC()">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="montant_ttc" class="form-label">
                                Montant TTC (€) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="montant_ttc" name="montant_ttc"
                                   value="<?php echo htmlspecialchars($devis['montant_ttc']); ?>"
                                   step="0.01" min="0" required readonly>
                        </div>
                    </div>

                    <!-- Sélection véhicule et client -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_vehicule" class="form-label">
                                Véhicule concerné <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="id_vehicule" name="id_vehicule" required>
                                <option value="">Sélectionner un véhicule</option>
                                <?php foreach ($vehicules as $vehicule): ?>
                                    <option value="<?php echo $vehicule['id_vehicule']; ?>"
                                        <?php echo $vehicule['id_vehicule'] == $devis['id_vehicule'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele'] . ' - ' . $vehicule['type']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="id_prospect" class="form-label">
                                Client (Prospect) <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="id_prospect" name="id_prospect" required>
                                <option value="">Sélectionner un client</option>
                                <?php foreach ($prospects as $prospect): ?>
                                    <option value="<?php echo $prospect['id_prospect']; ?>"
                                        <?php echo $prospect['id_prospect'] == $devis['id_prospect'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($prospect['prenom'] . ' ' . $prospect['nom'] . ' - ' . $prospect['entreprise']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Statut -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="statut" class="form-label">
                                Statut <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="statut" name="statut" required>
                                <?php foreach ($statuts as $statut): ?>
                                    <option value="<?php echo $statut; ?>"
                                        <?php echo $statut == $devis['statut'] ? 'selected' : ''; ?>>
                                        <?php echo $this->devisDao->getLibelleStatut($statut); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Informations de l'émetteur -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">Informations de l'émetteur</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="adresse_user" class="form-label">
                                    Adresse <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" id="adresse_user" name="adresse_user" rows="3" required>
                                    <?php echo htmlspecialchars($devis['adresse_user']); ?>
                                </textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="telephone_user" class="form-label">
                                        Téléphone <span class="text-danger">*</span>
                                    </label>
                                    <input type="tel" class="form-control" id="telephone_user" name="telephone_user"
                                           value="<?php echo htmlspecialchars($devis['telephone_user']); ?>"
                                           maxlength="20" required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="email_user" class="form-label">
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control" id="email_user" name="email_user"
                                           value="<?php echo htmlspecialchars($devis['email_user']); ?>"
                                           maxlength="100" required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="numero_siret_user" class="form-label">
                                        Numéro SIRET <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="numero_siret_user" name="numero_siret_user"
                                           value="<?php echo htmlspecialchars($devis['numero_siret_user']); ?>"
                                           maxlength="14" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Modifier le devis
                        </button>
                        <a href="/erp-php-mvc/public/devis" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Script de calcul du TTC -->
<script>
    function calculerTTC() {
        const montantHT = parseFloat(document.getElementById('montant_ht').value) || 0;
        const tva = parseFloat(document.getElementById('tva').value) || 0;
        const montantTTC = montantHT * (1 + tva / 100);
        document.getElementById('montant_ttc').value = montantTTC.toFixed(2);
    }

    // Calcul automatique au chargement
    document.addEventListener('DOMContentLoaded', function () {
        calculerTTC();
    });
</script>

<?php
$content = ob_get_clean();
$title = "Modifier le Devis";
require_once __DIR__ . '/../layout.php';
?>
