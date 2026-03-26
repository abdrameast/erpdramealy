<?php
require_once __DIR__ . '/../config/db.php';

class FactureDao {

    public function getAll($page = 1, $search = null, $statutFilter = null) {
        $db = Db::seConnecterBdd();
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $sql = "
            SELECT f.*, u.username, c.nom as client_nom, c.prenom as client_prenom, 
                   v.marque, v.modele, d.intitule as devis_intitule
            FROM facture f
            LEFT JOIN users u ON f.id_user = u.id_user
            LEFT JOIN client c ON f.id_client = c.id_client
            LEFT JOIN vehicule v ON f.id_vehicule = v.id_vehicule
            LEFT JOIN devis d ON f.id_devis = d.id_devis
            WHERE 1=1
        ";
        $params = [];

        if ($search) {
            $sql .= " AND (f.intitule LIKE :search OR f.numero_facture LIKE :search OR c.nom LIKE :search OR c.prenom LIKE :search)";
            $params['search'] = "%$search%";
        }

        if ($statutFilter) {
            $sql .= " AND f.statut = :statut";
            $params['statut'] = $statutFilter;
        }

        $sql .= " ORDER BY f.date_creation DESC LIMIT :limit OFFSET :offset";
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
            FROM facture f
            LEFT JOIN client c ON f.id_client = c.id_client
            WHERE 1=1
        ";
        $params = [];

        if ($search) {
            $sql .= " AND (f.intitule LIKE :search OR f.numero_facture LIKE :search OR c.nom LIKE :search OR c.prenom LIKE :search)";
            $params['search'] = "%$search%";
        }

        if ($statutFilter) {
            $sql .= " AND f.statut = :statut";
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
            SELECT f.*, u.username, c.nom as client_nom, c.prenom as client_prenom,
                   c.email as client_email, c.telephone as client_telephone,
                   v.marque, v.modele, v.type as vehicule_type,
                   d.intitule as devis_intitule, d.id_devis
            FROM facture f
            LEFT JOIN users u ON f.id_user = u.id_user
            LEFT JOIN client c ON f.id_client = c.id_client
            LEFT JOIN vehicule v ON f.id_vehicule = v.id_vehicule
            LEFT JOIN devis d ON f.id_devis = d.id_devis
            WHERE f.id_facture = :id
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(
        $numero_facture, $intitule, $montant_ht, $tva, $montant_ttc, $date_echeance,
        $statut, $id_user, $id_vehicule, $id_client, $id_devis, $adresse_user,
        $telephone_user, $email_user, $numero_siret_user
    ) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            INSERT INTO facture (
                numero_facture, intitule, montant_ht, tva, montant_ttc, date_echeance,
                statut, id_user, id_vehicule, id_client, id_devis, adresse_user,
                telephone_user, email_user, numero_siret_user
            ) VALUES (
                :numero_facture, :intitule, :montant_ht, :tva, :montant_ttc, :date_echeance,
                :statut, :id_user, :id_vehicule, :id_client, :id_devis, :adresse_user,
                :telephone_user, :email_user, :numero_siret_user
            )
        ");

        return $stmt->execute([
            'numero_facture' => $numero_facture,
            'intitule' => $intitule,
            'montant_ht' => $montant_ht,
            'tva' => $tva,
            'montant_ttc' => $montant_ttc,
            'date_echeance' => $date_echeance,
            'statut' => $statut,
            'id_user' => $id_user,
            'id_vehicule' => $id_vehicule,
            'id_client' => $id_client,
            'id_devis' => $id_devis,
            'adresse_user' => $adresse_user,
            'telephone_user' => $telephone_user,
            'email_user' => $email_user,
            'numero_siret_user' => $numero_siret_user
        ]);
    }

    public function update(
        $id, $intitule, $montant_ht, $tva, $montant_ttc, $date_echeance, $statut,
        $id_vehicule, $id_client, $adresse_user, $telephone_user, $email_user,
        $numero_siret_user
    ) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            UPDATE facture SET
                intitule = :intitule,
                montant_ht = :montant_ht,
                tva = :tva,
                montant_ttc = :montant_ttc,
                date_echeance = :date_echeance,
                statut = :statut,
                id_vehicule = :id_vehicule,
                id_client = :id_client,
                adresse_user = :adresse_user,
                telephone_user = :telephone_user,
                email_user = :email_user,
                numero_siret_user = :numero_siret_user
            WHERE id_facture = :id
        ");

        return $stmt->execute([
            'id' => $id,
            'intitule' => $intitule,
            'montant_ht' => $montant_ht,
            'tva' => $tva,
            'montant_ttc' => $montant_ttc,
            'date_echeance' => $date_echeance,
            'statut' => $statut,
            'id_vehicule' => $id_vehicule,
            'id_client' => $id_client,
            'adresse_user' => $adresse_user,
            'telephone_user' => $telephone_user,
            'email_user' => $email_user,
            'numero_siret_user' => $numero_siret_user
        ]);
    }

    public function delete($id) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("DELETE FROM facture WHERE id_facture = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function updateStatut($id, $statut, $date_paiement = null) {
        $db = Db::seConnecterBdd();
        
        if ($statut === 'payee' && $date_paiement === null) {
            $date_paiement = date('Y-m-d');
        }
        
        $sql = "UPDATE facture SET statut = :statut";
        $params = ['id' => $id, 'statut' => $statut];
        
        if ($date_paiement !== null) {
            $sql .= ", date_paiement = :date_paiement";
            $params['date_paiement'] = $date_paiement;
        }
        
        $sql .= " WHERE id_facture = :id";
        
        $stmt = $db->prepare($sql);
        return $stmt->execute($params);
    }

    public function getStats() {
        $db = Db::seConnecterBdd();
        $stmt = $db->query("
            SELECT 
                COUNT(*) as total_factures,
                SUM(montant_ttc) as chiffre_affaires,
                SUM(CASE WHEN statut = 'payee' THEN montant_ttc ELSE 0 END) as montant_paye,
                SUM(CASE WHEN statut = 'impayee' THEN montant_ttc ELSE 0 END) as montant_impaye,
                statut,
                COUNT(*) as nombre_par_statut
            FROM facture
            GROUP BY statut
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStatuts() {
        return ['impayee', 'payee', 'partiellement_payee', 'annulee'];
    }

    public function getLibelleStatut($statut) {
        $statuts = [
            'impayee' => 'Impayée',
            'payee' => 'Payée',
            'partiellement_payee' => 'Partiellement payée',
            'annulee' => 'Annulée',
            'en_retard' => 'En retard'
        ];
        return $statuts[$statut] ?? $statut;
    }

    public function getCouleurStatut($statut) {
        $couleurs = [
            'impayee' => 'warning',
            'payee' => 'success',
            'partiellement_payee' => 'info',
            'annulee' => 'secondary',
            'en_retard' => 'danger'
        ];
        return $couleurs[$statut] ?? 'secondary';
    }

    public function getFacturesEnRetard() {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            SELECT f.*, c.nom as client_nom, c.prenom as client_prenom
            FROM facture f
            LEFT JOIN client c ON f.id_client = c.id_client
            WHERE f.statut = 'impayee' AND f.date_echeance < CURDATE()
            ORDER BY f.date_echeance ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>