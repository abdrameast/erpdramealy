<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Liste des véhicules</h1>
    <a href="/erp-php-mvc/public/vehicules/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajouter un véhicule
    </a>
</div>

<!-- Formulaire de recherche et filtres -->
<form method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
        <input type="text" class="form-control" name="search" placeholder="Rechercher par marque, modèle ou type..." 
               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
    </div>
    <div class="col-md-3">
        <select class="form-select" name="type">
            <option value="">Tous les types</option>
            <?php foreach ($types as $type): ?>
                <option value="<?php echo $type; ?>" <?php echo (isset($_GET['type']) && $_GET['type'] === $type) ? 'selected' : ''; ?>>
                    <?php echo $type; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-outline-primary">Filtrer</button>
        <a href="/erp-php-mvc/public/vehicules" class="btn btn-outline-secondary">Réinitialiser</a>
    </div>
</form>

<?php if (empty($vehicules)): ?>
    <div class="alert alert-info">
        Aucun véhicule trouvé.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Type</th>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Couleur</th>
                    <th>Kilométrage</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vehicules as $vehicule): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($vehicule['id_vehicule']); ?></td>
                        <td>
                            <span class="badge bg-primary">
                                <?php echo htmlspecialchars($vehicule['type']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($vehicule['marque']); ?></td>
                        <td><?php echo htmlspecialchars($vehicule['modele']); ?></td>
                        <td><?php echo htmlspecialchars($vehicule['couleur']); ?></td>
                        <td><?php echo number_format($vehicule['kilometrage'], 0, ',', ' '); ?> km</td>
                        <td>
                            <a href="/erp-php-mvc/public/vehicules/show/<?php echo $vehicule['id_vehicule']; ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Voir
                            </a>
                            <a href="/erp-php-mvc/public/vehicules/edit/<?php echo $vehicule['id_vehicule']; ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Éditer
                            </a>
                            <a href="/erp-php-mvc/public/vehicules/delete/<?php echo $vehicule['id_vehicule']; ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ?')">
                                <i class="fas fa-trash"></i> Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search ?? ''); ?>&type=<?php echo urlencode($typeFilter ?? ''); ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php 
$content = ob_get_clean(); 
$title = "Liste des véhicules"; 
require_once __DIR__ . '/../layout.php'; 
?>
