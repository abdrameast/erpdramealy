<?php ob_start(); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2 class="card-title mb-0">
                    <i class="fas fa-user"></i> Détails du Prospect
                </h2>
            </div>

            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-12">
                        <h3 class="text-primary">
                            <?php echo htmlspecialchars($prospect['prenom']); ?>
                            <?php echo htmlspecialchars($prospect['nom']); ?>
                        </h3>
                        <p class="text-muted">
                            Prospect #<?php echo htmlspecialchars($prospect['id_prospect']); ?>
                        </p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h5 class="border-bottom pb-2">Informations personnelles</h5>
                        <dl class="row">
                            <dt class="col-sm-4">Email:</dt>
                            <dd class="col-sm-8">
                                <a href="mailto:<?php echo htmlspecialchars($prospect['email']); ?>" class="text-decoration-none">
                                    <?php echo htmlspecialchars($prospect['email']); ?>
                                </a>
                            </dd>

                            <dt class="col-sm-4">Téléphone:</dt>
                            <dd class="col-sm-8">
                                <?php if ($prospect['telephone']): ?>
                                    <a href="tel:<?php echo htmlspecialchars($prospect['telephone']); ?>" class="text-decoration-none">
                                        <?php echo htmlspecialchars($prospect['telephone']); ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Non renseigné</span>
                                <?php endif; ?>
                            </dd>

                            <dt class="col-sm-4">Entreprise:</dt>
                            <dd class="col-sm-8">
                                <?php echo $prospect['entreprise'] ? htmlspecialchars($prospect['entreprise']) : '<span class="text-muted">Indépendant</span>'; ?>
                            </dd>
                        </dl>
                    </div>

                    <div class="col-md-6">
                        <h5 class="border-bottom pb-2">Informations complémentaires</h5>
                        <dl class="row">
                            <dt class="col-sm-4">Adresse:</dt>
                            <dd class="col-sm-8">
                                <?php echo $prospect['adresse'] ? nl2br(htmlspecialchars($prospect['adresse'])) : '<span class="text-muted">Non renseignée</span>'; ?>
                            </dd>

                            <dt class="col-sm-4">Date création:</dt>
                            <dd class="col-sm-8">
                                <?php echo date('d/m/Y à H:i', strtotime($prospect['date_creation'])); ?>
                            </dd>

                            <dt class="col-sm-4">Dernière modif:</dt>
                            <dd class="col-sm-8">
                                <?php echo date('d/m/Y à H:i', strtotime($prospect['date_modification'])); ?>
                            </dd>
                        </dl>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="/erp-php-mvc/public/prospects" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour à la liste
                    </a>
                    <a href="/erp-php-mvc/public/prospects/edit/<?php echo $prospect['id_prospect']; ?>" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="/erp-php-mvc/public/prospects/delete/<?php echo $prospect['id_prospect']; ?>" class="btn btn-danger"
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce prospect ?')">
                        <i class="fas fa-trash"></i> Supprimer
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = "Détails du Prospect";
require_once __DIR__ . '/../layout.php';
?>
