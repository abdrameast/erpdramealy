<?php ob_start(); ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2 class="card-title mb-0">
                    <i class="fas fa-file-invoice"></i> Devis #<?php echo htmlspecialchars($devis['id_devis']); ?>
                </h2>
            </div>

            <div class="card-body">
                <!-- En-tête du devis -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h4 class="text-primary"><?php echo htmlspecialchars($devis['intitule']); ?></h4>
                        <p class="text-muted">
                            Créé le <?php echo date('d/m/Y à H:i', strtotime($devis['date_creation'])); ?>
                        </p>
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="badge bg-<?php echo $this->devisDao->getCouleurStatut($devis['statut']); ?> fs-6">
                            <?php echo $this->devisDao->getLibelleStatut($devis['statut']); ?>
                        </span>
                        <p class="mt-2">
                            <strong>Validité jusqu'au : <?php echo date('d/m/Y', strtotime($devis['date_validite'])); ?></strong>
                        </p>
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
                                    <dd class="col-sm-8"><?php echo number_format($devis['montant_ht'], 2, ',', ' '); ?> €</dd>

                                    <dt class="col-sm-4">TVA (<?php echo $devis['tva']; ?>%):</dt>
                                    <dd class="col-sm-8"><?php echo number_format($devis['montant_ht'] * $devis['tva'] / 100, 2, ',', ' '); ?> €</dd>

                                    <dt class="col-sm-4">Montant TTC:</dt>
                                    <dd class="col-sm-8">
                                        <strong><?php echo number_format($devis['montant_ttc'], 2, ',', ' '); ?> €</strong>
                                    </dd>
                                </dl>
                            </div>
                        </div>

                        <!-- Informations prospect -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">Client</h5>
                            </div>
                            <div class="card-body">
                                <h6><?php echo htmlspecialchars($devis['prospect_prenom'] . ' ' . $devis['prospect_nom']); ?></h6>
                                <?php if ($devis['prospect_email']): ?>
                                    <p class="mb-1"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($devis['prospect_email']); ?></p>
                                <?php endif; ?>
                                <?php if ($devis['prospect_telephone']): ?>
                                    <p class="mb-0"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($devis['prospect_telephone']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Informations véhicule et émetteur -->
                    <div class="col-md-6">
                        <?php if ($devis['marque']): ?>
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="card-title mb-0">Véhicule concerné</h5>
                                </div>
                                <div class="card-body">
                                    <h6><?php echo htmlspecialchars($devis['marque'] . ' ' . $devis['modele']); ?></h6>
                                    <p class="mb-0 text-muted">Type: <?php echo htmlspecialchars($devis['vehicule_type']); ?></p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Informations émetteur -->
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">Émetteur du devis</h5>
                            </div>
                            <div class="card-body">
                                <h6><?php echo htmlspecialchars($devis['username']); ?></h6>
                                <p class="mb-1"><?php echo nl2br(htmlspecialchars($devis['adresse_user'])); ?></p>
                                <p class="mb-1"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($devis['telephone_user']); ?></p>
                                <p class="mb-1"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($devis['email_user']); ?></p>
                                <p class="mb-0">SIRET: <?php echo htmlspecialchars($devis['numero_siret_user']); ?></p>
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
                        <form method="POST" action="/erp-php-mvc/public/devis/changer-statut/<?php echo $devis['id_devis']; ?>" class="row g-3">
                            <div class="col-md-6">
                                <select class="form-select" name="statut" required>
                                    <?php foreach ($this->devisDao->getStatuts() as $statut): ?>
                                        <option value="<?php echo $statut; ?>" <?php echo $statut == $devis['statut'] ? 'selected' : ''; ?>>
                                            <?php echo $this->devisDao->getLibelleStatut($statut); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-sync-alt"></i> Mettre à jour le statut
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="/erp-php-mvc/public/devis" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour à la liste
                    </a>
                    <a href="/erp-php-mvc/public/devis/edit/<?php echo $devis['id_devis']; ?>" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="/erp-php-mvc/public/devis/delete/<?php echo $devis['id_devis']; ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce devis ?')">
                        <i class="fas fa-trash"></i> Supprimer
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = "Devis #" . htmlspecialchars($devis['id_devis']);
require_once __DIR__ . '/../layout.php';
?>
