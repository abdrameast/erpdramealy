<?php ob_start(); ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Créer un rôle</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="/erp-php-mvc/public/roles/store">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom du rôle:</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary">Créer le rôle</button>
                        <a href="/erp-php-mvc/public/roles" class="btn btn-secondary">Retournner à la liste</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = "Create Role";
require_once __DIR__ . '/../layout.php';
?>