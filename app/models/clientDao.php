<?php
require_once __DIR__ . '/../config/db.php';

class ClientDao
{
    public function getAll($page = 1, $search = null)
    {
        $db = Db::seConnecterBdd();
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $sql = "SELECT * FROM client WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND (nom LIKE :search OR prenom LIKE :search OR email LIKE :search OR entreprise LIKE :search)";
            $params[':search'] = "%$search%";
        }

        $sql .= " ORDER BY date_creation DESC LIMIT :limit OFFSET :offset";

        $stmt = $db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll($search = null)
    {
        $db = Db::seConnecterBdd();
        $sql = "SELECT COUNT(*) as total FROM client WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND (nom LIKE :search OR prenom LIKE :search OR email LIKE :search OR entreprise LIKE :search)";
            $params[':search'] = "%$search%";
        }

        $stmt = $db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getById($id)
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("SELECT * FROM client WHERE id_client = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($nom, $prenom, $email, $telephone, $adresse, $entreprise)
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            INSERT INTO client (nom, prenom, email, telephone, adresse, entreprise, date_creation)
            VALUES (:nom, :prenom, :email, :telephone, :adresse, :entreprise, NOW())
        ");
        return $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':telephone' => $telephone,
            ':adresse' => $adresse,
            ':entreprise' => $entreprise
        ]);
    }

    public function createFromProspect($prospect)
    {
        return $this->create(
            $prospect['nom'],
            $prospect['prenom'],
            $prospect['email'],
            $prospect['telephone'],
            $prospect['adresse'],
            $prospect['entreprise']
        );
    }

    public function clientExists($email)
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM client WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    public function getStats()
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->query("
            SELECT 
                COUNT(*) as total_clients,
                COUNT(DISTINCT entreprise) as total_entreprises
            FROM client
        ");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>