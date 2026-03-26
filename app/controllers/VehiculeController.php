<?php
require_once __DIR__ . '/../models/VehiculeDao.php';

class VehiculeController
{
    private $vehiculeDao;

    public function __construct()
    {
        $this->vehiculeDao = new VehiculeDao();
    }

    public function index()
    {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : null;
        $typeFilter = isset($_GET['type']) ? htmlspecialchars($_GET['type']) : null;

        $vehicules = $this->vehiculeDao->getAll($page, $search, $typeFilter);
        $totalVehicules = $this->vehiculeDao->countAll($search, $typeFilter);
        $totalPages = ceil($totalVehicules / 10);
        $types = $this->vehiculeDao->getTypes();

        require __DIR__ . '/../views/vehicules/index.php';
    }

    public function show($id)
    {
        $vehicule = $this->vehiculeDao->getById($id);
        if (!$vehicule) {
            $_SESSION['message'] = "Véhicule non trouvé!";
            $_SESSION['message_type'] = "error";
            header('Location: /erp-php-mvc/public/vehicules');
            exit();
        }

        require __DIR__ . '/../views/vehicules/show.php';
    }

    public function create()
    {
        $types = $this->vehiculeDao->getTypes();
        $couleurs = $this->vehiculeDao->getCouleurs();
        $transmissions = $this->vehiculeDao->getTransmissions();
        $energies = $this->vehiculeDao->getEnergies();

        require __DIR__ . '/../views/vehicules/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = htmlspecialchars($_POST['type']);
            $marque = htmlspecialchars($_POST['marque']);
            $modele = htmlspecialchars($_POST['modele']);
            $couleur = htmlspecialchars($_POST['couleur']);
            $kilometrage = (int)$_POST['kilometrage'];
            $puissance = (int)$_POST['puissance'];
            $transmission = htmlspecialchars($_POST['transmission']);
            $energie = htmlspecialchars($_POST['energie']);

            // Validation supplémentaire
            $typesValides = $this->vehiculeDao->getTypes();
            $couleursValides = $this->vehiculeDao->getCouleurs();
            $transmissionsValides = $this->vehiculeDao->getTransmissions();
            $energiesValides = $this->vehiculeDao->getEnergies();

            if (
                !in_array($type, $typesValides) ||
                !in_array($couleur, $couleursValides) ||
                !in_array($transmission, $transmissionsValides) ||
                !in_array($energie, $energiesValides) ||
                strlen($marque) > 25 ||
                strlen($modele) > 25
            ) {
                $_SESSION['message'] = "Données invalides!";
                $_SESSION['message_type'] = "error";
                header('Location: /erp-php-mvc/public/vehicules/create');
                exit();
            }

            if ($this->vehiculeDao->create($type, $marque, $modele, $couleur, $kilometrage, $puissance, $transmission, $energie)) {
                $_SESSION['message'] = "Véhicule créé avec succès!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Erreur lors de la création du véhicule!";
                $_SESSION['message_type'] = "error";
            }

            header('Location: /erp-php-mvc/public/vehicules');
            exit();
        }
    }

    public function edit($id)
    {
        $vehicule = $this->vehiculeDao->getById($id);
        if (!$vehicule) {
            $_SESSION['message'] = "Véhicule non trouvé!";
            $_SESSION['message_type'] = "error";
            header('Location: /erp-php-mvc/public/vehicules');
            exit();
        }

        $types = $this->vehiculeDao->getTypes();
        $couleurs = $this->vehiculeDao->getCouleurs();
        $transmissions = $this->vehiculeDao->getTransmissions();
        $energies = $this->vehiculeDao->getEnergies();

        require __DIR__ . '/../views/vehicules/edit.php';
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = htmlspecialchars($_POST['type']);
            $marque = htmlspecialchars($_POST['marque']);
            $modele = htmlspecialchars($_POST['modele']);
            $couleur = htmlspecialchars($_POST['couleur']);
            $kilometrage = (int)$_POST['kilometrage'];
            $puissance = (int)$_POST['puissance'];
            $transmission = htmlspecialchars($_POST['transmission']);
            $energie = htmlspecialchars($_POST['energie']);

            // Validation supplémentaire
            $typesValides = $this->vehiculeDao->getTypes();
            $couleursValides = $this->vehiculeDao->getCouleurs();
            $transmissionsValides = $this->vehiculeDao->getTransmissions();
            $energiesValides = $this->vehiculeDao->getEnergies();

            if (
                !in_array($type, $typesValides) ||
                !in_array($couleur, $couleursValides) ||
                !in_array($transmission, $transmissionsValides) ||
                !in_array($energie, $energiesValides) ||
                strlen($marque) > 25 ||
                strlen($modele) > 25
            ) {
                $_SESSION['message'] = "Données invalides!";
                $_SESSION['message_type'] = "error";
                header("Location: /erp-php-mvc/public/vehicules/edit/$id");
                exit();
            }

            if ($this->vehiculeDao->update($id, $type, $marque, $modele, $couleur, $kilometrage, $puissance, $transmission, $energie)) {
                $_SESSION['message'] = "Véhicule modifié avec succès!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Erreur lors de la modification du véhicule!";
                $_SESSION['message_type'] = "error";
            }

            header('Location: /erp-php-mvc/public/vehicules');
            exit();
        }
    }

    public function delete($id)
    {
        if ($this->vehiculeDao->delete($id)) {
            $_SESSION['message'] = "Véhicule supprimé avec succès!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Erreur lors de la suppression du véhicule!";
            $_SESSION['message_type'] = "error";
        }

        header('Location: /erp-php-mvc/public/vehicules');
        exit();
    }
}
?>
