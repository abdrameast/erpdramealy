<?php
require_once __DIR__ . '/../models/Facture.php';
require_once __DIR__ . '/../models/FactureDao.php';
require_once __DIR__ . '/../models/UserDao.php';
require_once __DIR__ . '/../models/VehiculeDao.php';
require_once __DIR__ . '/../models/ClientDao.php';
require_once __DIR__ . '/../models/DevisDao.php';

class FactureController
{
    private $factureDao;
    private $userDao;
    private $vehiculeDao;
    private $clientDao;
    private $devisDao;

    public function __construct()
    {
        $this->factureDao = new FactureDao();
        $this->userDao = new UserDao();
        $this->vehiculeDao = new VehiculeDao();
        $this->clientDao = new ClientDao();
        $this->devisDao = new DevisDao();
    }

    public function index()
    {
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $search = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : null;
        $statutFilter = isset($_GET['statut']) ? htmlspecialchars($_GET['statut']) : null;

        $factures = $this->factureDao->getAll($page, $search, $statutFilter);
        $totalFactures = $this->factureDao->countAll($search, $statutFilter);
        $totalPages = ceil($totalFactures / 10);

        $stats = $this->factureDao->getStats();
        $statuts = $this->factureDao->getStatuts();
        $facturesEnRetard = $this->factureDao->getFacturesEnRetard();

        require __DIR__ . '/../views/factures/index.php';
    }

    public function show($id)
    {
        $facture = $this->factureDao->getById($id);

        if (!$facture) {
            $_SESSION['message'] = "Facture non trouvée!";
            $_SESSION['message_type'] = "error";
            header('Location: /erp-php-mvc/public/factures');
            exit();
        }

        require __DIR__ . '/../views/factures/show.php';
    }

    public function create()
    {
        $vehicules = $this->vehiculeDao->getAll();
        $clients = $this->clientDao->getAll();
        $devis = $this->devisDao->getAll(1, null, 'valide'); // Seuls les devis validés
        $statuts = $this->factureDao->getStatuts();

        require __DIR__ . '/../views/factures/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $intitule = htmlspecialchars(trim($_POST['intitule']));
            $montant_ht = (float) $_POST['montant_ht'];
            $tva = (float) $_POST['tva'];
            $date_echeance = htmlspecialchars($_POST['date_echeance']);
            $statut = htmlspecialchars($_POST['statut']);
            $id_vehicule = (int) $_POST['id_vehicule'];
            $id_client = (int) $_POST['id_client'];
            $id_devis = !empty($_POST['id_devis']) ? (int) $_POST['id_devis'] : null;
            $adresse_user = htmlspecialchars(trim($_POST['adresse_user']));
            $telephone_user = htmlspecialchars(trim($_POST['telephone_user']));
            $email_user = filter_var(trim($_POST['email_user']), FILTER_SANITIZE_EMAIL);
            $numero_siret_user = htmlspecialchars(trim($_POST['numero_siret_user']));

            // Validation des données obligatoires
            if (empty($intitule) || empty($date_echeance) || $montant_ht <= 0) {
                $_SESSION['message'] = "L'intitulé, la date d'échéance et le montant HT sont obligatoires!";
                $_SESSION['message_type'] = "error";
                header('Location: /erp-php-mvc/public/factures/create');
                exit();
            }

            // Calcul du montant TTC
            $montant_ttc = $montant_ht * (1 + $tva / 100);

            // Génération du numéro de facture
            $factureModel = new Facture();
            $numero_facture = $factureModel->genererNumeroFacture();

            // ID utilisateur (depuis la session ou valeur par défaut)
            $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 1;

            if (
                $this->factureDao->create(
                    $numero_facture,
                    $intitule,
                    $montant_ht,
                    $tva,
                    $montant_ttc,
                    $date_echeance,
                    $statut,
                    $id_user,
                    $id_vehicule,
                    $id_client,
                    $id_devis,
                    $adresse_user,
                    $telephone_user,
                    $email_user,
                    $numero_siret_user
                )
            ) {
                $_SESSION['message'] = "Facture créée avec succès!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Erreur lors de la création de la facture!";
                $_SESSION['message_type'] = "error";
            }

            header('Location: /erp-php-mvc/public/factures');
            exit();
        }
    }

    public function edit($id)
    {
        $facture = $this->factureDao->getById($id);

        if (!$facture) {
            $_SESSION['message'] = "Facture non trouvée!";
            $_SESSION['message_type'] = "error";
            header('Location: /erp-php-mvc/public/factures');
            exit();
        }

        $vehicules = $this->vehiculeDao->getAll();
        $clients = $this->clientDao->getAll();
        $devis = $this->devisDao->getAll(1, null, 'valide');
        $statuts = $this->factureDao->getStatuts();

        require __DIR__ . '/../views/factures/edit.php';
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $intitule = htmlspecialchars(trim($_POST['intitule']));
            $montant_ht = (float) $_POST['montant_ht'];
            $tva = (float) $_POST['tva'];
            $date_echeance = htmlspecialchars($_POST['date_echeance']);
            $statut = htmlspecialchars($_POST['statut']);
            $id_vehicule = (int) $_POST['id_vehicule'];
            $id_client = (int) $_POST['id_client'];
            $adresse_user = htmlspecialchars(trim($_POST['adresse_user']));
            $telephone_user = htmlspecialchars(trim($_POST['telephone_user']));
            $email_user = filter_var(trim($_POST['email_user']), FILTER_SANITIZE_EMAIL);
            $numero_siret_user = htmlspecialchars(trim($_POST['numero_siret_user']));

            // Validation des données obligatoires
            if (empty($intitule) || empty($date_echeance) || $montant_ht <= 0) {
                $_SESSION['message'] = "L'intitulé, la date d'échéance et le montant HT sont obligatoires!";
                $_SESSION['message_type'] = "error";
                header("Location: /erp-php-mvc/public/factures/edit/$id");
                exit();
            }

            // Calcul du montant TTC
            $montant_ttc = $montant_ht * (1 + $tva / 100);

            if (
                $this->factureDao->update(
                    $id,
                    $intitule,
                    $montant_ht,
                    $tva,
                    $montant_ttc,
                    $date_echeance,
                    $statut,
                    $id_vehicule,
                    $id_client,
                    $adresse_user,
                    $telephone_user,
                    $email_user,
                    $numero_siret_user
                )
            ) {
                $_SESSION['message'] = "Facture modifiée avec succès!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Erreur lors de la modification de la facture!";
                $_SESSION['message_type'] = "error";
            }

            header('Location: /erp-php-mvc/public/factures');
            exit();
        }
    }

    public function delete($id)
    {
        if ($this->factureDao->delete($id)) {
            $_SESSION['message'] = "Facture supprimée avec succès!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Erreur lors de la suppression de la facture!";
            $_SESSION['message_type'] = "error";
        }

        header('Location: /erp-php-mvc/public/factures');
        exit();
    }

    public function changerStatut($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $statut = htmlspecialchars($_POST['statut']);
            $date_paiement = !empty($_POST['date_paiement']) ? htmlspecialchars($_POST['date_paiement']) : null;

            if ($this->factureDao->updateStatut($id, $statut, $date_paiement)) {
                $_SESSION['message'] = "Statut de la facture mis à jour avec succès!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Erreur lors de la mise à jour du statut!";
                $_SESSION['message_type'] = "error";
            }

            header('Location: /erp-php-mvc/public/factures/show/' . $id);
            exit();
        }
    }

    /**
     * Crée une facture à partir d'un devis accepté
     */
    public function creerFactureDepuisDevis($devis)
    {
        $factureModel = new Facture();
        $numero_facture = $factureModel->genererNumeroFacture();

        // Date d'échéance : 30 jours après la date de création
        $date_echeance = date('Y-m-d', strtotime('+30 days'));

        // ID utilisateur (depuis la session ou valeur par défaut)
        $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 1;

        return $this->factureDao->create(
            $numero_facture,
            "Facture - " . $devis['intitule'],
            $devis['montant_ht'],
            $devis['tva'],
            $devis['montant_ttc'],
            $date_echeance,
            'impayee', // Statut initial
            $id_user,
            $devis['id_vehicule'],
            $devis['id_prospect'], // Ici id_prospect devient id_client
            $devis['id_devis'],
            $devis['adresse_user'],
            $devis['telephone_user'],
            $devis['email_user'],
            $devis['numero_siret_user']
        );
    }
}
?>