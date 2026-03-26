<?php
require_once __DIR__ . '/../config/db.php';

class DevisDao {

    public function getAll($page = 1, $search = null, $statutFilter = null) {
        $db = Db::seConnecterBdd();
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $sql = "
            SELECT d.*, u.username, p.nom as prospect_nom, p.prenom as prospect_prenom, 
                   v.marque, v.modele
            FROM devis d
            LEFT JOIN users u ON d.id_user = u.id_user
            LEFT JOIN prospect p ON d.id_prospect = p.id_prospect
            LEFT JOIN vehicule v ON d.id_vehicule = v.id_vehicule
            WHERE 1=1
        ";
        $params = [];

        if ($search) {
            $sql .= " AND (d.intitule LIKE :search OR p.nom LIKE :search OR p.prenom LIKE :search)";
            $params['search'] = "%$search%";
        }

        if ($statutFilter) {
            $sql .= " AND d.statut = :statut";
            $params['statut'] = $statutFilter;
        }

        $sql .= " ORDER BY d.date_creation DESC LIMIT :limit OFFSET :offset";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll($search = null, $statutFilter = null) {
        $db = Db::seConnecterBdd();
        $sql = "
            SELECT COUNT(*) as total
            FROM devis d
            LEFT JOIN prospect p ON d.id_prospect = p.id_prospect
            WHERE 1=1
        ";
        $params = [];

        if ($search) {
            $sql .= " AND (d.intitule LIKE :search OR p.nom LIKE :search OR p.prenom LIKE :search)";
            $params['search'] = "%$search%";
        }

        if ($statutFilter) {
            $sql .= " AND d.statut = :statut";
            $params['statut'] = $statutFilter;
        }

        $stmt = $db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getById($id) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            SELECT d.*, u.username, p.nom as prospect_nom, p.prenom as prospect_prenom,
                   p.email as prospect_email, p.telephone as prospect_telephone,
                   v.marque, v.modele, v.type as vehicule_type
            FROM devis d
            LEFT JOIN users u ON d.id_user = u.id_user
            LEFT JOIN prospect p ON d.id_prospect = p.id_prospect
            LEFT JOIN vehicule v ON d.id_vehicule = v.id_vehicule
            WHERE d.id_devis = :id
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(
        $intitule, $montant_ht, $tva, $montant_ttc, $date_validite, $statut,
        $id_user, $id_vehicule, $id_prospect, $adresse_user, $telephone_user,
        $email_user, $numero_siret_user
    ) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            INSERT INTO devis (
                intitule, montant_ht, tva, montant_ttc, date_validite, statut,
                id_user, id_vehicule, id_prospect, adresse_user, telephone_user,
                email_user, numero_siret_user
            ) VALUES (
                :intitule, :montant_ht, :tva, :montant_ttc, :date_validite, :statut,
                :id_user, :id_vehicule, :id_prospect, :adresse_user, :telephone_user,
                :email_user, :numero_siret_user
            )
        ");

        return $stmt->execute([
            'intitule' => $intitule,
            'montant_ht' => $montant_ht,
            'tva' => $tva,
            'montant_ttc' => $montant_ttc,
            'date_validite' => $date_validite,
            'statut' => $statut,
            'id_user' => $id_user,
            'id_vehicule' => $id_vehicule,
            'id_prospect' => $id_prospect,
            'adresse_user' => $adresse_user,
            'telephone_user' => $telephone_user,
            'email_user' => $email_user,
            'numero_siret_user' => $numero_siret_user
        ]);
    }

    public function update(
        $id, $intitule, $montant_ht, $tva, $montant_ttc, $date_validite, $statut,
        $id_vehicule, $id_prospect, $adresse_user, $telephone_user, $email_user,
        $numero_siret_user
    ) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            UPDATE devis SET
                intitule = :intitule,
                montant_ht = :montant_ht,
                tva = :tva,
                montant_ttc = :montant_ttc,
                date_validite = :date_validite,
                statut = :statut,
                id_vehicule = :id_vehicule,
                id_prospect = :id_prospect,
                adresse_user = :adresse_user,
                telephone_user = :telephone_user,
                email_user = :email_user,
                numero_siret_user = :numero_siret_user
            WHERE id_devis = :id
        ");

        return $stmt->execute([
            'id' => $id,
            'intitule' => $intitule,
            'montant_ht' => $montant_ht,
            'tva' => $tva,
            'montant_ttc' => $montant_ttc,
            'date_validite' => $date_validite,
            'statut' => $statut,
            'id_vehicule' => $id_vehicule,
            'id_prospect' => $id_prospect,
            'adresse_user' => $adresse_user,
            'telephone_user' => $telephone_user,
            'email_user' => $email_user,
            'numero_siret_user' => $numero_siret_user
        ]);
    }

    public function delete($id) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("DELETE FROM devis WHERE id_devis = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function updateStatut($id, $statut) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("UPDATE devis SET statut = :statut WHERE id_devis = :id");
        return $stmt->execute(['id' => $id, 'statut' => $statut]);
    }

    public function getStats() {
        $db = Db::seConnecterBdd();
        $stmt = $db->query("
            SELECT COUNT(*) as total_devis, SUM(montant_ttc) as chiffre_affaires,
                   statut, COUNT(*) as nombre_par_statut
            FROM devis
            GROUP BY statut
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStatuts() {
        return ['en_attente', 'valide', 'refuse', 'expire', 'annule'];
    }

    public function getLibelleStatut($statut) {
        $statuts = [
            'en_attente' => 'En attente',
            'valide' => 'Validé',
            'refuse' => 'Refusé',
            'expire' => 'Expiré',
            'annule' => 'Annulé'
        ];
        return $statuts[$statut] ?? $statut;
    }

    public function getCouleurStatut($statut) {
        $couleurs = [
            'en_attente' => 'warning',
            'valide' => 'success',
            'refuse' => 'danger',
            'expire' => 'secondary',
            'annule' => 'dark'
        ];
        return $couleurs[$statut] ?? 'secondary';
    }
}
?>
