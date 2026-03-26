<?php
session_start();

// Database connection
require_once __DIR__ . '/../app/config/db.php';

try {
    $db = Db::seConnecterBdd();
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// FRONT CONTROLLER
$request = $_SERVER['REQUEST_URI'];
$base_path = '/erp-php-mvc/public';

// Remove base path from request
$request = str_replace($base_path, '', $request);
$request = parse_url($request, PHP_URL_PATH);

// Load controllers
require_once __DIR__ . '/../app/controllers/UserController.php';
require_once __DIR__ . '/../app/controllers/RoleController.php';
require_once __DIR__ . '/../app/controllers/VehiculeController.php';
require_once __DIR__ . '/../app/controllers/ProspectController.php';
require_once __DIR__ . '/../app/controllers/DevisController.php';
require_once __DIR__ . '/../app/controllers/FactureController.php';
// Simple routing
switch ($request) {

    case '/':
    case '/users':
        $controller = new UserController();
        $controller->index();
        break;

    case '/users/create':
        $controller = new UserController();
        $controller->create();
        break;

    case '/users/store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new UserController();
            $controller->store();
        }
        break;

    case '/roles':
        $controller = new RoleController();
        $controller->index();
        break;

    case '/roles/create':
        $controller = new RoleController();
        $controller->create();
        break;

    case '/roles/store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new RoleController();
            $controller->store();
        }
        break;

    // Routes pour les véhicules
    case '/vehicules':
        $controller = new VehiculeController();
        $controller->index();
        break;

    case '/vehicules/create':
        $controller = new VehiculeController();
        $controller->create();
        break;

    case '/vehicules/store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new VehiculeController();
            $controller->store();
        }
        break;
case '/prospects':
$controller = new ProspectController();
$controller->index();
break;

case '/prospects/create':
$controller = new ProspectController();
$controller->create();
break;

case '/prospects/store':
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$controller = new ProspectController();
$controller->store();
}
break;
case '/devis':
$controller = new DevisController();
$controller->index();
break;

case '/devis/create':
$controller = new DevisController();
$controller->create();
break;

case '/devis/store':
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$controller = new DevisController();
$controller->store();
}
break;
case '/factures':
    $controller = new FactureController();
    $controller->index();
    break;

case '/factures/create':
    $controller = new FactureController();
    $controller->create();
    break;

case '/factures/store':
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller = new FactureController();
        $controller->store();
    }
    break;
    default:
        // Handle dynamic routes
        if (preg_match('#^/users/edit/(\d+)$#', $request, $matches)) {
            $controller = new UserController();
            $controller->edit($matches[1]);

        } elseif (preg_match('#^/users/update/(\d+)$#', $request, $matches)) {
            $controller = new UserController();
            $controller->update($matches[1]);

        } elseif (preg_match('#^/users/delete/(\d+)$#', $request, $matches)) {
            $controller = new UserController();
            $controller->delete($matches[1]);

        } elseif (preg_match('#^/roles/edit/(\d+)$#', $request, $matches)) {
            $controller = new RoleController();
            $controller->edit($matches[1]);

        } elseif (preg_match('#^/roles/update/(\d+)$#', $request, $matches)) {
            $controller = new RoleController();
            $controller->update($matches[1]);

        } elseif (preg_match('#^/roles/delete/(\d+)$#', $request, $matches)) {
            $controller = new RoleController();
            $controller->delete($matches[1]);

        } elseif (preg_match('#^/vehicules/show/(\d+)$#', $request, $matches)) {
            $controller = new VehiculeController();
            $controller->show($matches[1]);

        } elseif (preg_match('#^/vehicules/edit/(\d+)$#', $request, $matches)) {
            $controller = new VehiculeController();
            $controller->edit($matches[1]);

        } elseif (preg_match('#^/vehicules/update/(\d+)$#', $request, $matches)) {
            $controller = new VehiculeController();
            $controller->update($matches[1]);

        } elseif (preg_match('#^/vehicules/delete/(\d+)$#', $request, $matches)) {
            $controller = new VehiculeController();
            $controller->delete($matches[1]);

        } 
        elseif (preg_match('#^/prospects/show/(\d+)$#', $request, $matches)) {
$controller = new ProspectController();
$controller->show($matches[1]);
} elseif (preg_match('#^/prospects/edit/(\d+)$#', $request, $matches)) {
$controller = new ProspectController();
$controller->edit($matches[1]);
} elseif (preg_match('#^/prospects/update/(\d+)$#', $request, $matches)) {
$controller = new ProspectController();
$controller->update($matches[1]);
} elseif (preg_match('#^/prospects/delete/(\d+)$#', $request, $matches)) {
$controller = new ProspectController();
$controller->delete($matches[1]);
}
elseif (preg_match('#^/devis/show/(\d+)$#', $request, $matches)) {
$controller = new DevisController();
$controller->show($matches[1]);
} elseif (preg_match('#^/devis/edit/(\d+)$#', $request, $matches)) {
$controller = new DevisController();
$controller->edit($matches[1]);
} elseif (preg_match('#^/devis/update/(\d+)$#', $request, $matches)) {
$controller = new DevisController();
$controller->update($matches[1]);
} elseif (preg_match('#^/devis/delete/(\d+)$#', $request, $matches)) {
$controller = new DevisController();
$controller->delete($matches[1]);
} elseif (preg_match('#^/devis/changer-statut/(\d+)$#', $request, $matches)) {
$controller = new DevisController();
$controller->changerStatut($matches[1]);
}
elseif (preg_match('#^/factures/show/(\d+)$#', $request, $matches)) {
    $controller = new FactureController();
    $controller->show($matches[1]);
} elseif (preg_match('#^/factures/edit/(\d+)$#', $request, $matches)) {
    $controller = new FactureController();
    $controller->edit($matches[1]);
} elseif (preg_match('#^/factures/update/(\d+)$#', $request, $matches)) {
    $controller = new FactureController();
    $controller->update($matches[1]);
} elseif (preg_match('#^/factures/delete/(\d+)$#', $request, $matches)) {
    $controller = new FactureController();
    $controller->delete($matches[1]);
} elseif (preg_match('#^/factures/changer-statut/(\d+)$#', $request, $matches)) {
    $controller = new FactureController();
    $controller->changerStatut($matches[1]);
}
        else {
            http_response_code(404);
            echo "<h1>404 - Page not found</h1>";
            echo "<p>Requested URL: " . $request . "</p>";
        }
        break;
}
?>
