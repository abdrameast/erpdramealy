<?php
require_once __DIR__ . '/../config/db.php';

/**
 * Classe ProspectDao
 * Gère toutes les opérations CRUD sur la table `prospect`
 */
class ProspectDao
{
    /**
     * Récupère la liste des prospects (avec pagination et recherche facultative)
     */
    public function getAll($page = 1, $search = null)
    {
        $db = Db::seConnecterBdd();
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $sql = "SELECT * FROM prospect WHERE 1=1";
        $params = [];

        // Filtrage par recherche
        if ($search) {
            $sql .= " AND (nom LIKE :search OR prenom LIKE :search OR email LIKE :search OR entreprise LIKE :search)";
            $params[':search'] = "%$search%";
        }

        $sql .= " ORDER BY date_creation DESC LIMIT :limit OFFSET :offset";

        $stmt = $db->prepare($sql);

        // Bind des paramètres
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compte le nombre total de prospects (pour la pagination)
     */
    public function countAll($search = null)
    {
        $db = Db::seConnecterBdd();
        $sql = "SELECT COUNT(*) as total FROM prospect WHERE 1=1";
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

    /**
     * Récupère un prospect par son ID
     */
    public function getById($id)
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("SELECT * FROM prospect WHERE id_prospect = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crée un nouveau prospect
     */
    public function create($nom, $prenom, $email, $telephone, $adresse, $entreprise)
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            INSERT INTO prospect (nom, prenom, email, telephone, adresse, entreprise, date_creation)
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

    /**
     * Met à jour un prospect existant
     */
    public function update($id, $nom, $prenom, $email, $telephone, $adresse, $entreprise)
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            UPDATE prospect 
            SET nom = :nom,
                prenom = :prenom,
                email = :email,
                telephone = :telephone,
                adresse = :adresse,
                entreprise = :entreprise,
                date_modification = NOW()
            WHERE id_prospect = :id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':telephone' => $telephone,
            ':adresse' => $adresse,
            ':entreprise' => $entreprise
        ]);
    }

    /**
     * Supprime un prospect par ID
     */
    public function delete($id)
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("DELETE FROM prospect WHERE id_prospect = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Récupère des statistiques simples sur les prospects (7 derniers jours)
     */
    public function getStats()
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->query("
            SELECT 
                COUNT(*) as total_prospects,
                COUNT(DISTINCT entreprise) as total_entreprises,
                DATE(date_creation) as date_creation,
                COUNT(*) as nouveaux_par_jour
            FROM prospect
            WHERE date_creation >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DATE(date_creation)
            ORDER BY date_creation DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
