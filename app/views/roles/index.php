<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Liste des rôles</h1>
    <a href="/erp-php-mvc/public/roles/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Créer un rôle
    </a>
</div>

<?php if (empty($roles)): ?>
    <div class="alert alert-info">
        Aucun rôle trouvé. Créez-en un pour commencer.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roles as $role): ?>
                <tr>
                    <td><?php echo htmlspecialchars($role['id_role']); ?></td>
                    <td><?php echo htmlspecialchars($role['name']); ?></td>
                    <td>
                        <a href="/erp-php-mvc/public/roles/edit/<?php echo $role['id_role']; ?>" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Éditer
                        </a>
                        <a href="/erp-php-mvc/public/roles/delete/<?php echo $role['id_role']; ?>" class="btn btn-sm btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this role?')">
                            <i class="fas fa-trash"></i> Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
$title = "Role List";
require_once __DIR__ . '/../layout.php';
?>