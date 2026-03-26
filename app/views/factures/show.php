<?php ob_start(); ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2 class="card-title mb-0">
                    <i class="fas fa-file-invoice"></i> Facture <?php echo htmlspecialchars($facture['numero_facture']); ?>
                </h2>
            </div>

            <div class="card-body">
                <!-- En-tête de la facture -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h4 class="text-primary"><?php echo htmlspecialchars($facture['intitule']); ?></h4>
                        <p class="text-muted">
                            Créée le <?php echo date('d/m/Y à H:i', strtotime($facture['date_creation'])); ?>
                        </p>
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="badge bg-<?php 
                            $statut = $facture['statut'];
                            if ($statut === 'impayee' && strtotime($facture['date_echeance']) < time()) {
                                echo 'danger';
                            } else {
                                echo $this->factureDao->getCouleurStatut($statut);
                            }
                        ?> fs-6">
                            <?php 
                            $statut = $facture['statut'];
                            if ($statut === 'impayee' && strtotime($facture['date_echeance']) < time()) {
                                echo 'En retard';
                            } else {
                                echo $this->factureDao->getLibelleStatut($statut);
                            }
                            ?>
                        </span>
                        <p class="mt-2">
                            <strong>Échéance : <?php echo date('d/m/Y', strtotime($facture['date_echeance'])); ?></strong>
                        </p>
                        <?php if ($facture['date_paiement']): ?>
                            <p class="mb-0">
                                <strong>Payée le : <?php echo date('d/m/Y', strtotime($facture['date_paiement'])); ?></strong>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row">
                    <!-- Informations commerciales -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">Informations commerciales</h5>
                            </div>
                            <div class="card-body">
                                <dl class="row">
                                    <dt class="col-sm-4">Montant HT:</dt>
                                    <dd class="col-sm-8"><?php echo number_format($facture['montant_ht'], 2, ',', ' '); ?> €</dd>

                                    <dt class="col-sm-4">TVA (<?php echo $facture['tva']; ?>%):</dt>
                                    <dd class="col-sm-8"><?php echo number_format($facture['montant_ht'] * $facture['tva'] / 100, 2, ',', ' '); ?> €</dd>

                                    <dt class="col-sm-4">Montant TTC:</dt>
                                    <dd class="col-sm-8">
                                        <strong><?php echo number_format($facture['montant_ttc'], 2, ',', ' '); ?> €</strong>
                                    </dd>
                                </dl>
                            </div>
                        </div>

                        <!-- Informations client -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">Client</h5>
                            </div>
                            <div class="card-body">
                                <h6><?php echo htmlspecialchars($facture['client_prenom'] . ' ' . $facture['client_nom']); ?></h6>
                                <?php if ($facture['client_email']): ?>
                                    <p class="mb-1"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($facture['client_email']); ?></p>
                                <?php endif; ?>
                                <?php if ($facture['client_telephone']): ?>
                                    <p class="mb-0"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($facture['client_telephone']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Informations véhicule et émetteur -->
                    <div class="col-md-6">
                        <?php if ($facture['marque']): ?>
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="card-title mb-0">Véhicule concerné</h5>
                                </div>
                                <div class="card-body">
                                    <h6><?php echo htmlspecialchars($facture['marque'] . ' ' . $facture['modele']); ?></h6>
                                    <p class="mb-0 text-muted">Type: <?php echo htmlspecialchars($facture['vehicule_type']); ?></p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($facture['id_devis']): ?>
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="card-title mb-0">Devis associé</h5>
                                </div>
                                <div class="card-body">
                                    <h6><?php echo htmlspecialchars($facture['devis_intitule']); ?></h6>
                                    <p class="mb-0">Devis #<?php echo $facture['id_devis']; ?></p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Informations émetteur -->
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">Émetteur de la facture</h5>
                            </div>
                            <div class="card-body">
                                <h6><?php echo htmlspecialchars($facture['username']); ?></h6>
                                <p class="mb-1"><?php echo nl2br(htmlspecialchars($facture['adresse_user'])); ?></p>
                                <p class="mb-1"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($facture['telephone_user']); ?></p>
                                <p class="mb-1"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($facture['email_user']); ?></p>
                                <p class="mb-0">SIRET: <?php echo htmlspecialchars($facture['numero_siret_user']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Changement de statut -->
                <div class="card mt-4">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Changer le statut</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="/erp-php-mvc/public/factures/changer-statut/<?php echo $facture['id_facture']; ?>" class="row g-3">
                            <div class="col-md-4">
                                <select class="form-select" name="statut" required>
                                    <?php foreach ($this->factureDao->getStatuts() as $statut): ?>
                                        <option value="<?php echo $statut; ?>" <?php echo $statut == $facture['statut'] ? 'selected' : ''; ?>>
                                            <?php echo $this->factureDao->getLibelleStatut($statut); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="date_paiement" class="form-label">Date de paiement (optionnel)</label>
                                <input type="date" class="form-control" id="date_paiement" name="date_paiement"
                                       value="<?php echo $facture['date_paiement'] ? date('Y-m-d', strtotime($facture['date_paiement'])) : ''; ?>">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-warning mt-4">
                                    <i class="fas fa-sync-alt"></i> Mettre à jour le statut
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="/erp-php-mvc/public/factures" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour à la liste
                    </a>
                    <a href="/erp-php-mvc/public/factures/edit/<?php echo $facture['id_facture']; ?>" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="/erp-php-mvc/public/factures/delete/<?php echo $facture['id_facture']; ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette facture ?')">
                        <i class="fas fa-trash"></i> Supprimer
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = "Facture " . htmlspecialchars($facture['numero_facture']);
require_once __DIR__ . '/../layout.php';
?>