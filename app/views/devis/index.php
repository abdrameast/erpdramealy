<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gestion des Devis</h1>
    <a href="/erp-php-mvc/public/devis/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouveau Devis
    </a>
</div>

<!-- Cartes de statistiques -->
<div class="row mb-4">
    <?php
    $chiffreAffaires = 0;
    $statsByStatut = [];

    foreach ($stats as $stat) {
        if ($stat['statut'] === 'valide') {
            $chiffreAffaires = $stat['chiffre_affaires'];
        }
        $statsByStatut[$stat['statut']] = $stat['nombre_par_statut'];
    }
    ?>

    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo number_format($totalDevis, 0, ',', ' '); ?></h4>
                        <p>Devis total</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-file-invoice fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo number_format($chiffreAffaires, 2, ',', ' '); ?> €</h4>
                        <p>Chiffre d'affaires</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-euro-sign fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $statsByStatut['en_attente'] ?? 0; ?></h4>
                        <p>En attente</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $totalPages; ?></h4>
                        <p>Pages</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-copy fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Formulaire de recherche et filtres -->
<form method="GET" class="row g-3 mb-4">
    <div class="col-md-6">
        <input 
            type="text" 
            class="form-control" 
            name="search" 
            placeholder="Rechercher par intitulé ou nom du prospect..."
            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
        >
    </div>

    <div class="col-md-3">
        <select class="form-select" name="statut">
            <option value="">Tous les statuts</option>
            <?php foreach ($statuts as $statut): ?>
                <option 
                    value="<?php echo $statut; ?>" 
                    <?php echo (isset($_GET['statut']) && $_GET['statut'] === $statut) ? 'selected' : ''; ?>
                >
                    <?php echo $this->devisDao->getLibelleStatut($statut); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-3">
        <button type="submit" class="btn btn-outline-primary w-100">
            <i class="fas fa-search"></i> Filtrer
        </button>
    </div>
</form>

<?php if (empty($devis)): ?>
    <div class="alert alert-info text-center">
        <i class="fas fa-info-circle"></i> Aucun devis trouvé.
        <?php if (isset($_GET['search']) || isset($_GET['statut'])): ?>
            <br><small>Essayez avec d'autres critères de recherche.</small>
        <?php else: ?>
            <br><small>Commencez par créer votre premier devis.</small>
        <?php endif; ?>
    </div>
<?php else: ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Intitulé</th>
                    <th>Prospect</th>
                    <th>Véhicule</th>
                    <th>Montant TTC</th>
                    <th>Date validité</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($devis as $devi): ?>
                    <tr>
                        <td>#<?php echo htmlspecialchars($devi['id_devis']); ?></td>
                        <td><?php echo htmlspecialchars($devi['intitule']); ?></td>
                        <td><?php echo htmlspecialchars($devi['prospect_prenom'] . ' ' . $devi['prospect_nom']); ?></td>
                        <td>
                            <?php if ($devi['marque']): ?>
                                <?php echo htmlspecialchars($devi['marque'] . ' ' . $devi['modele']); ?>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo number_format($devi['montant_ttc'], 2, ',', ' '); ?> €</strong>
                            <br>
                            <small class="text-muted">
                                HT: <?php echo number_format($devi['montant_ht'], 2, ',', ' '); ?> €
                            </small>
                        </td>
                        <td>
                            <?php echo date('d/m/Y', strtotime($devi['date_validite'])); ?>
                            <?php if (strtotime($devi['date_validite']) < time() && $devi['statut'] == 'en_attente'): ?>
                                <br><small class="text-danger">Expiré</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-<?php echo $this->devisDao->getCouleurStatut($devi['statut']); ?>">
                                <?php echo $this->devisDao->getLibelleStatut($devi['statut']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="/erp-php-mvc/public/devis/show/<?php echo $devi['id_devis']; ?>" 
                                   class="btn btn-sm btn-info" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/erp-php-mvc/public/devis/edit/<?php echo $devi['id_devis']; ?>" 
                                   class="btn btn-sm btn-warning" title="Éditer">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="/erp-php-mvc/public/devis/delete/<?php echo $devi['id_devis']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce devis ?')" 
                                   title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav aria-label="Navigation des devis">
            <ul class="pagination justify-content-center">
                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link"
                       href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search ?? ''); ?>&statut=<?php echo urlencode($statutFilter ?? ''); ?>">
                        <i class="fas fa-chevron-left"></i> Précédent
                    </a>
                </li>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link"
                           href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search ?? ''); ?>&statut=<?php echo urlencode($statutFilter ?? ''); ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                    <a class="page-link"
                       href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search ?? ''); ?>&statut=<?php echo urlencode($statutFilter ?? ''); ?>">
                        Suivant <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
$title = "Gestion des Devis";
require_once __DIR__ . '/../layout.php';
?>
