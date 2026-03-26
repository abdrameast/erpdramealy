<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gestion des Prospects</h1>
    <a href="/erp-php-mvc/public/prospects/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouveau Prospect
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo number_format($totalProspects, 0, ',', ' '); ?></h4>
                        <p>Prospects total</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo count($stats); ?></h4>
                        <p>Nouveaux (7j)</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $totalPages; ?></h4>
                        <p>Pages</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-file-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form method="GET" class="row g-3 mb-4">
    <div class="col-md-8">
        <input type="text" class="form-control" name="search" placeholder="Rechercher par nom, prénom, email ou entreprise..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-outline-primary w-100">
            <i class="fas fa-search"></i> Rechercher
        </button>
    </div>
    <div class="col-md-2">
        <a href="/erp-php-mvc/public/prospects" class="btn btn-outline-secondary w-100">
            <i class="fas fa-refresh"></i> Actualiser
        </a>
    </div>
</form>

<?php if (empty($prospects)): ?>
<div class="alert alert-info text-center">
    <i class="fas fa-info-circle"></i> Aucun prospect trouvé.
    <?php if (isset($_GET['search'])): ?>
        <br><small>Essayez avec d'autres termes de recherche.</small>
    <?php else: ?>
        <br><small>Commencez par ajouter votre premier prospect.</small>
    <?php endif; ?>
</div>
<?php else: ?>
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom & Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Entreprise</th>
                <th>Date création</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prospects as $prospect): ?>
            <tr>
                <td><?php echo htmlspecialchars($prospect['id_prospect']); ?></td>
                <td><strong><?php echo htmlspecialchars($prospect['nom']); ?> <?php echo htmlspecialchars($prospect['prenom']); ?></strong></td>
                <td>
                    <a href="mailto:<?php echo htmlspecialchars($prospect['email']); ?>" class="text-decoration-none">
                        <?php echo htmlspecialchars($prospect['email']); ?>
                    </a>
                </td>
                <td>
                    <?php if ($prospect['telephone']): ?>
                        <a href="tel:<?php echo htmlspecialchars($prospect['telephone']); ?>" class="text-decoration-none">
                            <?php echo htmlspecialchars($prospect['telephone']); ?>
                        </a>
                    <?php else: ?>
                        <span class="text-muted">Non renseigné</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php echo $prospect['entreprise'] ? htmlspecialchars($prospect['entreprise']) : '<span class="text-muted">Indépendant</span>'; ?>
                </td>
                <td>
                    <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($prospect['date_creation'])); ?></small>
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="/erp-php-mvc/public/prospects/show/<?php echo $prospect['id_prospect']; ?>" class="btn btn-sm btn-info" title="Voir">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="/erp-php-mvc/public/prospects/edit/<?php echo $prospect['id_prospect']; ?>" class="btn btn-sm btn-warning" title="Éditer">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="/erp-php-mvc/public/prospects/delete/<?php echo $prospect['id_prospect']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce prospect ?')" title="Supprimer">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
<nav aria-label="Navigation des prospects">
    <ul class="pagination justify-content-center">
        <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search ?? ''); ?>">
                <i class="fas fa-chevron-left"></i> Précédent
            </a>
        </li>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search ?? ''); ?>">
                    <?php echo $i; ?>
                </a>
            </li>
        <?php endfor; ?>
        <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search ?? ''); ?>">
                Suivant <i class="fas fa-chevron-right"></i>
            </a>
        </li>
    </ul>
</nav>
<?php endif; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
$title = "Gestion des Prospects";
require_once __DIR__ . '/../layout.php';
?>
