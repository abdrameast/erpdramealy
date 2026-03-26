<?php
require_once __DIR__ . '/../config/db.php';

class VehiculeDao
{
    public function getAll($page = 1, $search = null, $typeFilter = null)
    {
        $db = Db::seConnecterBdd();
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $sql = "SELECT * FROM vehicule WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND (marque LIKE :search OR modele LIKE :search OR type LIKE :search)";
            $params['search'] = "%$search%";
        }

        if ($typeFilter) {
            $sql .= " AND type = :type";
            $params['type'] = $typeFilter;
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

    public function countAll($search = null, $typeFilter = null)
    {
        $db = Db::seConnecterBdd();
        $sql = "SELECT COUNT(*) as total FROM vehicule WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND (marque LIKE :search OR modele LIKE :search OR type LIKE :search)";
            $params['search'] = "%$search%";
        }

        if ($typeFilter) {
            $sql .= " AND type = :type";
            $params['type'] = $typeFilter;
        }

        $stmt = $db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getById($id)
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("SELECT * FROM vehicule WHERE id_vehicule = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($type, $marque, $modele, $couleur, $kilometrage, $puissance, $transmission, $energie)
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            INSERT INTO vehicule (type, marque, modele, couleur, kilometrage, puissance, transmission, energie)
            VALUES (:type, :marque, :modele, :couleur, :kilometrage, :puissance, :transmission, :energie)
        ");

        return $stmt->execute([
            'type' => $type,
            'marque' => $marque,
            'modele' => $modele,
            'couleur' => $couleur,
            'kilometrage' => $kilometrage,
            'puissance' => $puissance,
            'transmission' => $transmission,
            'energie' => $energie
        ]);
    }

    public function update($id, $type, $marque, $modele, $couleur, $kilometrage, $puissance, $transmission, $energie)
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            UPDATE vehicule
            SET type = :type, marque = :marque, modele = :modele, couleur = :couleur,
                kilometrage = :kilometrage, puissance = :puissance, transmission = :transmission, energie = :energie
            WHERE id_vehicule = :id
        ");

        return $stmt->execute([
            'id' => $id,
            'type' => $type,
            'marque' => $marque,
            'modele' => $modele,
            'couleur' => $couleur,
            'kilometrage' => $kilometrage,
            'puissance' => $puissance,
            'transmission' => $transmission,
            'energie' => $energie
        ]);
    }

    public function delete($id)
    {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("DELETE FROM vehicule WHERE id_vehicule = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getTypes()
    {
        return ['Scooter', 'Moto', 'Trotinette'];
    }

    public function getCouleurs()
    {
        return ['Blanc', 'Noir', 'Gris', 'Bleu', 'Rouge'];
    }

    public function getTransmissions()
    {
        return ['Auto', 'Manuelle'];
    }

    public function getEnergies()
    {
        return ['Electrique', 'Thermique'];
    }
}
?>