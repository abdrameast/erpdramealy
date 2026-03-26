<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gestion des Factures</h1>
    <a href="/erp-php-mvc/public/factures/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouvelle Facture
    </a>
</div>

<!-- Cartes de statistiques -->
<div class="row mb-4">
    <?php
    $chiffreAffaires = 0;
    $montantPaye = 0;
    $montantImpaye = 0;
    $statsByStatut = [];

    foreach ($stats as $stat) {
        if ($stat['statut'] === 'payee') {
            $montantPaye = $stat['montant_paye'];
        } elseif ($stat['statut'] === 'impayee') {
            $montantImpaye = $stat['montant_impaye'];
        }
        $chiffreAffaires += $stat['chiffre_affaires'];
        $statsByStatut[$stat['statut']] = $stat['nombre_par_statut'];
    }
    ?>

    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo number_format($totalFactures, 0, ',', ' '); ?></h4>
                        <p>Factures total</p>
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
                        <h4><?php echo number_format($montantImpaye, 2, ',', ' '); ?> €</h4>
                        <p>Encaissements en attente</p>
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

<!-- Alertes pour les factures en retard -->
<?php if (!empty($facturesEnRetard)): ?>
<div class="alert alert-danger mb-4">
    <h5><i class="fas fa-exclamation-triangle"></i> Factures en retard</h5>
    <ul class="mb-0">
        <?php foreach ($facturesEnRetard as $facture): ?>
            <li>
                <strong><?php echo htmlspecialchars($facture['numero_facture']); ?></strong> - 
                <?php echo htmlspecialchars($facture['client_prenom'] . ' ' . $facture['client_nom']); ?> - 
                <?php echo number_format($facture['montant_ttc'], 2, ',', ' '); ?> € - 
                Échéance: <?php echo date('d/m/Y', strtotime($facture['date_echeance'])); ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- Formulaire de recherche et filtres -->
<form method="GET" class="row g-3 mb-4">
    <div class="col-md-6">
        <input 
            type="text" 
            class="form-control" 
            name="search" 
            placeholder="Rechercher par intitulé, numéro de facture ou nom du client..."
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
                    <?php echo $this->factureDao->getLibelleStatut($statut); ?>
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

<?php if (empty($factures)): ?>
    <div class="alert alert-info text-center">
        <i class="fas fa-info-circle"></i> Aucune facture trouvée.
        <?php if (isset($_GET['search']) || isset($_GET['statut'])): ?>
            <br><small>Essayez avec d'autres critères de recherche.</small>
        <?php else: ?>
            <br><small>Commencez par créer votre première facture.</small>
        <?php endif; ?>
    </div>
<?php else: ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Numéro</th>
                    <th>Intitulé</th>
                    <th>Client</th>
                    <th>Véhicule</th>
                    <th>Montant TTC</th>
                    <th>Date échéance</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($factures as $facture): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($facture['numero_facture']); ?></strong>
                            <?php if ($facture['id_devis']): ?>
                                <br><small class="text-muted">Devis #<?php echo $facture['id_devis']; ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($facture['intitule']); ?></td>
                        <td><?php echo htmlspecialchars($facture['client_prenom'] . ' ' . $facture['client_nom']); ?></td>
                        <td>
                            <?php if ($facture['marque']): ?>
                                <?php echo htmlspecialchars($facture['marque'] . ' ' . $facture['modele']); ?>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo number_format($facture['montant_ttc'], 2, ',', ' '); ?> €</strong>
                            <br>
                            <small class="text-muted">
                                HT: <?php echo number_format($facture['montant_ht'], 2, ',', ' '); ?> €
                            </small>
                        </td>
                        <td>
                            <?php echo date('d/m/Y', strtotime($facture['date_echeance'])); ?>
                            <?php 
                            $statut = $facture['statut'];
                            $dateEcheance = strtotime($facture['date_echeance']);
                            $today = time();
                            if ($statut === 'impayee' && $dateEcheance < $today): ?>
                                <br><small class="text-danger">En retard</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-<?php 
                                $statut = $facture['statut'];
                                if ($statut === 'impayee' && strtotime($facture['date_echeance']) < time()) {
                                    echo 'danger';
                                } else {
                                    echo $this->factureDao->getCouleurStatut($statut);
                                }
                            ?>">
                                <?php 
                                $statut = $facture['statut'];
                                if ($statut === 'impayee' && strtotime($facture['date_echeance']) < time()) {
                                    echo 'En retard';
                                } else {
                                    echo $this->factureDao->getLibelleStatut($statut);
                                }
                                ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="/erp-php-mvc/public/factures/show/<?php echo $facture['id_facture']; ?>" 
                                   class="btn btn-sm btn-info" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/erp-php-mvc/public/factures/edit/<?php echo $facture['id_facture']; ?>" 
                                   class="btn btn-sm btn-warning" title="Éditer">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="/erp-php-mvc/public/factures/delete/<?php echo $facture['id_facture']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette facture ?')" 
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
        <nav aria-label="Navigation des factures">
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
$title = "Gestion des Factures";
require_once __DIR__ . '/../layout.php';
?>