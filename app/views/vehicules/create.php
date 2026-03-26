<?php ob_start(); ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Ajouter un véhicule</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="/erp-php-mvc/public/vehicules/store">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Type:</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Choisir un type</option>
                                <?php foreach ($types as $type): ?>
                                    <option value="<?php echo $type; ?>">
                                        <?php echo $type; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="marque" class="form-label">Marque:</label>
                            <input
                                type="text"
                                class="form-control"
                                id="marque"
                                name="marque"
                                maxlength="25"
                                required
                            >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="modele" class="form-label">Modèle:</label>
                            <input
                                type="text"
                                class="form-control"
                                id="modele"
                                name="modele"
                                maxlength="25"
                                required
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="couleur" class="form-label">Couleur:</label>
                            <select class="form-select" id="couleur" name="couleur" required>
                                <option value="">Choisir une couleur</option>
                                <?php foreach ($couleurs as $couleur): ?>
                                    <option value="<?php echo $couleur; ?>">
                                        <?php echo $couleur; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kilometrage" class="form-label">Kilométrage:</label>
                            <input
                                type="number"
                                class="form-control"
                                id="kilometrage"
                                name="kilometrage"
                                min="0"
                                value="0"
                                required
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="puissance" class="form-label">Puissance (ch):</label>
                            <input
                                type="number"
                                class="form-control"
                                id="puissance"
                                name="puissance"
                                min="1"
                                value="50"
                                required
                            >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="transmission" class="form-label">Transmission:</label>
                            <select class="form-select" id="transmission" name="transmission" required>
                                <option value="">Choisir une transmission</option>
                                <?php foreach ($transmissions as $transmission): ?>
                                    <option value="<?php echo $transmission; ?>">
                                        <?php echo $transmission; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="energie" class="form-label">Énergie:</label>
                            <select class="form-select" id="energie" name="energie" required>
                                <option value="">Choisir une énergie</option>
                                <?php foreach ($energies as $energie): ?>
                                    <option value="<?php echo $energie; ?>">
                                        <?php echo $energie; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary">Créer le véhicule</button>
                        <a href="/erp-php-mvc/public/vehicules" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = "Ajouter un véhicule";
require_once __DIR__ . '/../layout.php';
?>
