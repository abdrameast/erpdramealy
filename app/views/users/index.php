<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Liste des utilisateurs</h1>
    <a href="/erp-php-mvc/public/users/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Créer un utilisateur
    </a>
</div>

<?php if (empty($users)): ?>
    <div class="alert alert-info">
        No users found. Create one to get started!
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nom d'utilisateur</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['id_user']); ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td>
                        <span class="badge bg-secondary">
                            <?php echo htmlspecialchars($user['role_name'] ?? 'No Role'); ?>
                        </span>
                    </td>
                    <td>
                        <a href="/erp-php-mvc/public/users/edit/<?php echo $user['id_user']; ?>" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Éditer
                        </a>
                        <a href="/erp-php-mvc/public/users/delete/<?php echo $user['id_user']; ?>" class="btn btn-sm btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this user?')">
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
$title = "User List";
require_once __DIR__ . '/../layout.php';
?>