<?php
require_once __DIR__ . '/../models/DevisDao.php';
require_once __DIR__ . '/../models/UserDao.php';
require_once __DIR__ . '/../models/VehiculeDao.php';
require_once __DIR__ . '/../models/ProspectDao.php';
require_once __DIR__ . '/../models/ClientDao.php';
require_once __DIR__ . '/FactureController.php'; // CORRIGER LE CHEMIN

class DevisController
{
    private $devisDao;
    private $userDao;
    private $vehiculeDao;
    private $prospectDao;
    private $factureController;
    private $clientDao;

    public function __construct()
    {
        $this->devisDao = new DevisDao();
        $this->userDao = new UserDao();
        $this->vehiculeDao = new VehiculeDao();
        $this->prospectDao = new ProspectDao();
        $this->clientDao = new ClientDao();
        $this->factureController = new FactureController();
    }

    public function index()
    {
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $search = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : null;
        $statutFilter = isset($_GET['statut']) ? htmlspecialchars($_GET['statut']) : null;

        $devis = $this->devisDao->getAll($page, $search, $statutFilter);
        $totalDevis = $this->devisDao->countAll($search, $statutFilter);
        $totalPages = ceil($totalDevis / 10);

        $stats = $this->devisDao->getStats();
        $statuts = $this->devisDao->getStatuts();

        require __DIR__ . '/../views/devis/index.php';
    }

    public function show($id)
    {
        $devis = $this->devisDao->getById($id);

        if (!$devis) {
            $_SESSION['message'] = "Devis non trouvé!";
            $_SESSION['message_type'] = "error";
            header('Location: /erp-php-mvc/public/devis');
            exit();
        }

        require __DIR__ . '/../views/devis/show.php';
    }

    public function create()
    {
        $vehicules = $this->vehiculeDao->getAll();
        $prospects = $this->prospectDao->getAll();
        $statuts = $this->devisDao->getStatuts();

        require __DIR__ . '/../views/devis/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Récupération et validation des données
            $intitule = htmlspecialchars(trim($_POST['intitule']));
            $montant_ht = (float) $_POST['montant_ht'];
            $tva = (float) $_POST['tva'];
            $date_validite = htmlspecialchars($_POST['date_validite']);
            $statut = htmlspecialchars($_POST['statut']);
            $id_vehicule = (int) $_POST['id_vehicule'];
            $id_prospect = (int) $_POST['id_prospect'];
            $adresse_user = htmlspecialchars(trim($_POST['adresse_user']));
            $telephone_user = htmlspecialchars(trim($_POST['telephone_user']));
            $email_user = filter_var(trim($_POST['email_user']), FILTER_SANITIZE_EMAIL);
            $numero_siret_user = htmlspecialchars(trim($_POST['numero_siret_user']));

            // Validation des données obligatoires
            if (empty($intitule) || empty($date_validite) || $montant_ht <= 0) {
                $_SESSION['message'] = "L'intitulé, la date de validité et le montant HT sont obligatoires!";
                $_SESSION['message_type'] = "error";
                header('Location: /erp-php-mvc/public/devis/create');
                exit();
            }

            // Calcul du montant TTC
            $montant_ttc = $montant_ht * (1 + $tva / 100);

            // ID utilisateur (depuis la session ou valeur par défaut)
            $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 1;

            if (
                $this->devisDao->create(
                    $intitule,
                    $montant_ht,
                    $tva,
                    $montant_ttc,
                    $date_validite,
                    $statut,
                    $id_user,
                    $id_vehicule,
                    $id_prospect,
                    $adresse_user,
                    $telephone_user,
                    $email_user,
                    $numero_siret_user
                )
            ) {
                $_SESSION['message'] = "Devis créé avec succès!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Erreur lors de la création du devis!";
                $_SESSION['message_type'] = "error";
            }

            header('Location: /erp-php-mvc/public/devis');
            exit();
        }
    }

    public function edit($id)
    {
        $devis = $this->devisDao->getById($id);

        if (!$devis) {
            $_SESSION['message'] = "Devis non trouvé!";
            $_SESSION['message_type'] = "error";
            header('Location: /erp-php-mvc/public/devis');
            exit();
        }

        $vehicules = $this->vehiculeDao->getAll();
        $prospects = $this->prospectDao->getAll();
        $statuts = $this->devisDao->getStatuts();

        require __DIR__ . '/../views/devis/edit.php';
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $intitule = htmlspecialchars(trim($_POST['intitule']));
            $montant_ht = (float) $_POST['montant_ht'];
            $tva = (float) $_POST['tva'];
            $date_validite = htmlspecialchars($_POST['date_validite']);
            $statut = htmlspecialchars($_POST['statut']);
            $id_vehicule = (int) $_POST['id_vehicule'];
            $id_prospect = (int) $_POST['id_prospect'];
            $adresse_user = htmlspecialchars(trim($_POST['adresse_user']));
            $telephone_user = htmlspecialchars(trim($_POST['telephone_user']));
            $email_user = filter_var(trim($_POST['email_user']), FILTER_SANITIZE_EMAIL);
            $numero_siret_user = htmlspecialchars(trim($_POST['numero_siret_user']));

            // Validation des données obligatoires
            if (empty($intitule) || empty($date_validite) || $montant_ht <= 0) {
                $_SESSION['message'] = "L'intitulé, la date de validité et le montant HT sont obligatoires!";
                $_SESSION['message_type'] = "error";
                header("Location: /erp-php-mvc/public/devis/edit/$id");
                exit();
            }

            // Calcul du montant TTC
            $montant_ttc = $montant_ht * (1 + $tva / 100);

            if (
                $this->devisDao->update(
                    $id,
                    $intitule,
                    $montant_ht,
                    $tva,
                    $montant_ttc,
                    $date_validite,
                    $statut,
                    $id_vehicule,
                    $id_prospect,
                    $adresse_user,
                    $telephone_user,
                    $email_user,
                    $numero_siret_user
                )
            ) {
                $_SESSION['message'] = "Devis modifié avec succès!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Erreur lors de la modification du devis!";
                $_SESSION['message_type'] = "error";
            }

            header('Location: /erp-php-mvc/public/devis');
            exit();
        }
    }

    public function delete($id)
    {
        if ($this->devisDao->delete($id)) {
            $_SESSION['message'] = "Devis supprimé avec succès!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Erreur lors de la suppression du devis!";
            $_SESSION['message_type'] = "error";
        }

        header('Location: /erp-php-mvc/public/devis');
        exit();
    }

    public function changerStatut($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $statut = htmlspecialchars($_POST['statut']);

            if ($this->devisDao->updateStatut($id, $statut)) {
                
                // Si le statut passe à "valide", créer une facture et transformer le prospect en client
                if ($statut === 'valide') {
                    $this->creerFactureEtClientDepuisDevis($id);
                }

                $_SESSION['message'] = "Statut du devis mis à jour avec succès!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Erreur lors de la mise à jour du statut!";
                $_SESSION['message_type'] = "error";
            }

            header('Location: /erp-php-mvc/public/devis/show/' . $id);
            exit();
        }
    }

    /**
     * Crée une facture et transforme le prospect en client lorsqu'un devis est validé
     */
    private function creerFactureEtClientDepuisDevis($id_devis)
    {
        // Récupérer le devis
        $devis = $this->devisDao->getById($id_devis);
        
        if (!$devis) {
            return false;
        }

        // Récupérer le prospect associé
        $prospect = $this->prospectDao->getById($devis['id_prospect']);
        
        if (!$prospect) {
            return false;
        }

        // Vérifier si le client existe déjà
        if (!$this->clientDao->clientExists($prospect['email'])) {
            // Créer le client à partir du prospect
            $this->clientDao->createFromProspect($prospect);
        }

        // Récupérer l'ID du client créé
        $clientId = $this->getLastInsertId();
        
        // Créer la facture
        return $this->factureController->creerFactureDepuisDevis($devis, $clientId);
    }

    /**
     * Récupère le dernier ID inséré
     */
    private function getLastInsertId()
    {
        $db = Db::seConnecterBdd();
        return $db->lastInsertId();
    }
}
?>