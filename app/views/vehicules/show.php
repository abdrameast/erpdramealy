<?php ob_start(); ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Détails du véhicule</h2>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">ID:</dt>
                    <dd class="col-sm-9"><?php echo htmlspecialchars($vehicule['id_vehicule']); ?></dd>

                    <dt class="col-sm-3">Type:</dt>
                    <dd class="col-sm-9">
                        <span class="badge bg-primary">
                            <?php echo htmlspecialchars($vehicule['type']); ?>
                        </span>
                    </dd>

                    <dt class="col-sm-3">Marque:</dt>
                    <dd class="col-sm-9"><?php echo htmlspecialchars($vehicule['marque']); ?></dd>

                    <dt class="col-sm-3">Modèle:</dt>
                    <dd class="col-sm-9"><?php echo htmlspecialchars($vehicule['modele']); ?></dd>

                    <dt class="col-sm-3">Couleur:</dt>
                    <dd class="col-sm-9"><?php echo htmlspecialchars($vehicule['couleur']); ?></dd>

                    <dt class="col-sm-3">Kilométrage:</dt>
                    <dd class="col-sm-9">
                        <?php echo number_format($vehicule['kilometrage'], 0, ',', ' '); ?> km
                    </dd>

                    <dt class="col-sm-3">Puissance:</dt>
                    <dd class="col-sm-9">
                        <?php echo htmlspecialchars($vehicule['puissance']); ?> ch
                    </dd>

                    <dt class="col-sm-3">Transmission:</dt>
                    <dd class="col-sm-9"><?php echo htmlspecialchars($vehicule['transmission']); ?></dd>

                    <dt class="col-sm-3">Énergie:</dt>
                    <dd class="col-sm-9"><?php echo htmlspecialchars($vehicule['energie']); ?></dd>

                    <dt class="col-sm-3">Date création:</dt>
                    <dd class="col-sm-9"><?php echo htmlspecialchars($vehicule['date_creation']); ?></dd>

                    <dt class="col-sm-3">Dernière modification:</dt>
                    <dd class="col-sm-9"><?php echo htmlspecialchars($vehicule['date_modification']); ?></dd>
                </dl>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="/erp-php-mvc/public/vehicules" class="btn btn-secondary">Retour à la liste</a>
                    <?php if (isset($_SESSION['id_role']) && $_SESSION['id_role'] == 1): ?>
                        <a
                            href="/erp-php-mvc/public/vehicules/edit/<?php echo $vehicule['id_vehicule']; ?>"
                            class="btn btn-warning"
                        >
                            Éditer
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = "Détails du véhicule";
require_once __DIR__ . '/../layout.php';
?>
