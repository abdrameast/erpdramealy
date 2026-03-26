<?php ob_start(); ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h2 class="card-title mb-0">
                    <i class="fas fa-file-invoice-dollar"></i> Nouvelle Facture
                </h2>
            </div>

            <div class="card-body">
                <form method="POST" action="/erp-php-mvc/public/factures/store" id="formFacture">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="intitule" class="form-label">
                                Intitulé de la facture <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="intitule" name="intitule" maxlength="255" required
                                   placeholder="">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="date_echeance" class="form-label">
                                Date d'échéance <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control" id="date_echeance" name="date_echeance" required
                                   min="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="montant_ht" class="form-label">
                                Montant HT (€) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="montant_ht" name="montant_ht" step="0.01" min="0" required
                                   placeholder="0.00" onchange="calculerTTC()">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="tva" class="form-label">
                                TVA (%) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="tva" name="tva" step="0.01" min="0" value="20.00" required
                                   placeholder="20.00" onchange="calculerTTC()">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="montant_ttc" class="form-label">
                                Montant TTC (€) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="montant_ttc" name="montant_ttc" step="0.01" min="0" required
                                   placeholder="0.00" readonly>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_vehicule" class="form-label">
                                Véhicule concerné
                            </label>
                            <select class="form-select" id="id_vehicule" name="id_vehicule">
                                <option value="">Sélectionner un véhicule</option>
                                <?php foreach ($vehicules as $vehicule): ?>
                                    <option value="<?php echo $vehicule['id_vehicule']; ?>">
                                        <?php echo htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele'] . ' - ' . $vehicule['type']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="id_client" class="form-label">
                                Client <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="id_client" name="id_client" required>
                                <option value="">Sélectionner un client</option>
                                <?php foreach ($clients as $client): ?>
                                    <option value="<?php echo $client['id_client']; ?>">
                                        <?php echo htmlspecialchars($client['prenom'] . ' ' . $client['nom'] . ' - ' . $client['entreprise']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_devis" class="form-label">
                                Devis associé (optionnel)
                            </label>
                            <select class="form-select" id="id_devis" name="id_devis">
                                <option value="">Sélectionner un devis</option>
                                <?php foreach ($devis as $devi): ?>
                                    <option value="<?php echo $devi['id_devis']; ?>">
                                        #<?php echo $devi['id_devis']; ?> - <?php echo htmlspecialchars($devi['intitule']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="statut" class="form-label">
                                Statut <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="statut" name="statut" required>
                                <?php foreach ($statuts as $statut): ?>
                                    <option value="<?php echo $statut; ?>">
                                        <?php echo $this->factureDao->getLibelleStatut($statut); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">Informations de l'émetteur</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="adresse_user" class="form-label">
                                    Adresse <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" id="adresse_user" name="adresse_user" rows="3" required
                                          placeholder="Adresse complète de l'entreprise"></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="telephone_user" class="form-label">
                                        Téléphone <span class="text-danger">*</span>
                                    </label>
                                    <input type="tel" class="form-control" id="telephone_user" name="telephone_user" maxlength="20" required
                                           placeholder="+33 1 23 45 67 89">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="email_user" class="form-label">
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control" id="email_user" name="email_user" maxlength="100" required
                                           placeholder="contact@entreprise.com">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="numero_siret_user" class="form-label">
                                        Numéro SIRET <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="numero_siret_user" name="numero_siret_user" maxlength="14" required
                                           placeholder="12345678901234">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Créer la facture
                        </button>
                        <a href="/erp-php-mvc/public/factures" class="btn btn-secondary">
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

<script>
    function calculerTTC() {
        const montantHT = parseFloat(document.getElementById('montant_ht').value) || 0;
        const tva = parseFloat(document.getElementById('tva').value) || 0;
        const montantTTC = montantHT * (1 + tva / 100);
        document.getElementById('montant_ttc').value = montantTTC.toFixed(2);
    }

    // Calcul automatique au chargement
    document.addEventListener('DOMContentLoaded', function() {
        calculerTTC();
    });
</script>

<?php
$content = ob_get_clean();
$title = "Nouvelle Facture";
require_once __DIR__ . '/../layout.php';
?>