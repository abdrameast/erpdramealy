<?php
require_once __DIR__ . '/../models/ProspectDao.php';

class ProspectController
{
    private $prospectDao;

    public function __construct()
    {
        $this->prospectDao = new ProspectDao();
    }

    /**
     * Affiche la liste des prospects avec pagination, recherche et stats
     */
    public function index()
    {
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $search = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : null;

        $prospects = $this->prospectDao->getAll($page, $search);
        $totalProspects = $this->prospectDao->countAll($search);
        $totalPages = ceil($totalProspects / 10);

        $stats = $this->prospectDao->getStats();

        require __DIR__ . '/../views/prospects/index.php';
    }

    /**
     * Affiche les détails d’un prospect spécifique
     */
    public function show($id)
    {
        $prospect = $this->prospectDao->getById($id);

        if (!$prospect) {
            $_SESSION['message'] = "Prospect non trouvé !";
            $_SESSION['message_type'] = "error";
            header('Location: /erp-php-mvc/public/prospects');
            exit();
        }

        require __DIR__ . '/../views/prospects/show.php';
    }

    /**
     * Affiche le formulaire de création d’un prospect
     */
    public function create()
    {
        require __DIR__ . '/../views/prospects/create.php';
    }

    /**
     * Enregistre un nouveau prospect
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = htmlspecialchars(trim($_POST['nom']));
            $prenom = htmlspecialchars(trim($_POST['prenom']));
            $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $telephone = htmlspecialchars(trim($_POST['telephone']));
            $adresse = htmlspecialchars(trim($_POST['adresse']));
            $entreprise = htmlspecialchars(trim($_POST['entreprise']));

            // Validation des données
            if (empty($nom) || empty($prenom) || empty($email)) {
                $_SESSION['message'] = "Le nom, prénom et email sont obligatoires !";
                $_SESSION['message_type'] = "error";
                header('Location: /erp-php-mvc/public/prospects/create');
                exit();
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['message'] = "L'adresse email n'est pas valide !";
                $_SESSION['message_type'] = "error";
                header('Location: /erp-php-mvc/public/prospects/create');
                exit();
            }

            // Enregistrement
            $success = $this->prospectDao->create($nom, $prenom, $email, $telephone, $adresse, $entreprise);

            $_SESSION['message'] = $success ? "Prospect créé avec succès !" : "Erreur lors de la création du prospect !";
            $_SESSION['message_type'] = $success ? "success" : "error";

            header('Location: /erp-php-mvc/public/prospects');
            exit();
        }
    }

    /**
     * Affiche le formulaire d’édition d’un prospect
     */
    public function edit($id)
    {
        $prospect = $this->prospectDao->getById($id);

        if (!$prospect) {
            $_SESSION['message'] = "Prospect non trouvé !";
            $_SESSION['message_type'] = "error";
            header('Location: /erp-php-mvc/public/prospects');
            exit();
        }

        require __DIR__ . '/../views/prospects/edit.php';
    }

    /**
     * Met à jour un prospect existant
     */
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = htmlspecialchars(trim($_POST['nom']));
            $prenom = htmlspecialchars(trim($_POST['prenom']));
            $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $telephone = htmlspecialchars(trim($_POST['telephone']));
            $adresse = htmlspecialchars(trim($_POST['adresse']));
            $entreprise = htmlspecialchars(trim($_POST['entreprise']));

            // Validation
            if (empty($nom) || empty($prenom) || empty($email)) {
                $_SESSION['message'] = "Le nom, prénom et email sont obligatoires !";
                $_SESSION['message_type'] = "error";
                header("Location: /erp-php-mvc/public/prospects/edit/$id");
                exit();
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['message'] = "L'adresse email n'est pas valide !";
                $_SESSION['message_type'] = "error";
                header("Location: /erp-php-mvc/public/prospects/edit/$id");
                exit();
            }

            $success = $this->prospectDao->update($id, $nom, $prenom, $email, $telephone, $adresse, $entreprise);

            $_SESSION['message'] = $success ? "Prospect modifié avec succès !" : "Erreur lors de la modification du prospect !";
            $_SESSION['message_type'] = $success ? "success" : "error";

            header('Location: /erp-php-mvc/public/prospects');
            exit();
        }
    }

    /**
     * Supprime un prospect
     */
    public function delete($id)
    {
        $success = $this->prospectDao->delete($id);

        $_SESSION['message'] = $success ? "Prospect supprimé avec succès !" : "Erreur lors de la suppression du prospect !";
        $_SESSION['message_type'] = $success ? "success" : "error";

        header('Location: /erp-php-mvc/public/prospects');
        exit();
    }
}
?>
