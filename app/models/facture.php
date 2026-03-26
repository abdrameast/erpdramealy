<?php
/**
 * Classe Facture - Modèle pour la gestion des factures dans l'ERP
 *
 * @property int $id_facture
 * @property string $numero_facture
 * @property string $intitule
 * @property float $montant_ht
 * @property float $tva
 * @property float $montant_ttc
 * @property string $date_creation
 * @property string $date_echeance
 * @property string|null $date_paiement
 * @property string $statut
 * @property int $id_user
 * @property int $id_vehicule
 * @property int $id_client
 * @property int|null $id_devis
 * @property string $adresse_user
 * @property string $telephone_user
 * @property string $email_user
 * @property string $numero_siret_user
 */
class Facture
{
    private $id_facture;
    private $numero_facture;
    private $intitule;
    private $montant_ht;
    private $tva;
    private $montant_ttc;
    private $date_creation;
    private $date_echeance;
    private $date_paiement;
    private $statut;
    private $id_user;
    private $id_vehicule;
    private $id_client;
    private $id_devis;
    private $adresse_user;
    private $telephone_user;
    private $email_user;
    private $numero_siret_user;

    public function __construct(
        $id_facture = null,
        $numero_facture = "",
        $intitule = "",
        $montant_ht = 0.0,
        $tva = 20.0,
        $montant_ttc = 0.0,
        $date_creation = "",
        $date_echeance = "",
        $date_paiement = null,
        $statut = "impayee",
        $id_user = null,
        $id_vehicule = null,
        $id_client = null,
        $id_devis = null,
        $adresse_user = "",
        $telephone_user = "",
        $email_user = "",
        $numero_siret_user = ""
    ) {
        $this->id_facture = $id_facture;
        $this->numero_facture = $numero_facture;
        $this->intitule = $intitule;
        $this->montant_ht = $montant_ht;
        $this->tva = $tva;
        $this->montant_ttc = $montant_ttc;
        $this->date_creation = $date_creation;
        $this->date_echeance = $date_echeance;
        $this->date_paiement = $date_paiement;
        $this->statut = $statut;
        $this->id_user = $id_user;
        $this->id_vehicule = $id_vehicule;
        $this->id_client = $id_client;
        $this->id_devis = $id_devis;
        $this->adresse_user = $adresse_user;
        $this->telephone_user = $telephone_user;
        $this->email_user = $email_user;
        $this->numero_siret_user = $numero_siret_user;
    }

    // ==================== GETTERS ====================
    public function getIdFacture() { return $this->id_facture; }
    public function getNumeroFacture() { return $this->numero_facture; }
    public function getIntitule() { return $this->intitule; }
    public function getMontantHt() { return $this->montant_ht; }
    public function getTva() { return $this->tva; }
    public function getMontantTtc() { return $this->montant_ttc; }
    public function getDateCreation() { return $this->date_creation; }
    public function getDateEcheance() { return $this->date_echeance; }
    public function getDatePaiement() { return $this->date_paiement; }
    public function getStatut() { return $this->statut; }
    public function getIdUser() { return $this->id_user; }
    public function getIdVehicule() { return $this->id_vehicule; }
    public function getIdClient() { return $this->id_client; }
    public function getIdDevis() { return $this->id_devis; }
    public function getAdresseUser() { return $this->adresse_user; }
    public function getTelephoneUser() { return $this->telephone_user; }
    public function getEmailUser() { return $this->email_user; }
    public function getNumeroSiretUser() { return $this->numero_siret_user; }

    // ==================== SETTERS ====================
    public function setNumeroFacture($numero_facture) { $this->numero_facture = $numero_facture; }
    public function setIntitule($intitule) { $this->intitule = $intitule; }
    public function setMontantHt($montant_ht) { $this->montant_ht = $montant_ht; }
    public function setTva($tva) { $this->tva = $tva; }
    public function setMontantTtc($montant_ttc) { $this->montant_ttc = $montant_ttc; }
    public function setDateCreation($date_creation) { $this->date_creation = $date_creation; }
    public function setDateEcheance($date_echeance) { $this->date_echeance = $date_echeance; }
    public function setDatePaiement($date_paiement) { $this->date_paiement = $date_paiement; }
    public function setStatut($statut) { $this->statut = $statut; }
    public function setIdUser($id_user) { $this->id_user = $id_user; }
    public function setIdVehicule($id_vehicule) { $this->id_vehicule = $id_vehicule; }
    public function setIdClient($id_client) { $this->id_client = $id_client; }
    public function setIdDevis($id_devis) { $this->id_devis = $id_devis; }
    public function setAdresseUser($adresse_user) { $this->adresse_user = $adresse_user; }
    public function setTelephoneUser($telephone_user) { $this->telephone_user = $telephone_user; }
    public function setEmailUser($email_user) { $this->email_user = $email_user; }
    public function setNumeroSiretUser($numero_siret_user) { $this->numero_siret_user = $numero_siret_user; }

    // ==================== MÉTHODES UTILITAIRES ====================
    public function toArray()
    {
        return [
            'id_facture' => $this->id_facture,
            'numero_facture' => $this->numero_facture,
            'intitule' => $this->intitule,
            'montant_ht' => $this->montant_ht,
            'tva' => $this->tva,
            'montant_ttc' => $this->montant_ttc,
            'date_creation' => $this->date_creation,
            'date_echeance' => $this->date_echeance,
            'date_paiement' => $this->date_paiement,
            'statut' => $this->statut,
            'id_user' => $this->id_user,
            'id_vehicule' => $this->id_vehicule,
            'id_client' => $this->id_client,
            'id_devis' => $this->id_devis,
            'adresse_user' => $this->adresse_user,
            'telephone_user' => $this->telephone_user,
            'email_user' => $this->email_user,
            'numero_siret_user' => $this->numero_siret_user
        ];
    }

    public function calculerMontantTtc()
    {
        $this->montant_ttc = $this->montant_ht * (1 + $this->tva / 100);
        return $this->montant_ttc;
    }

    public function estImpayee()
    {
        return $this->statut === 'impayee';
    }

    public function estEnRetard()
    {
        if ($this->statut !== 'impayee') {
            return false;
        }
        $dateEcheance = DateTime::createFromFormat('Y-m-d', $this->date_echeance);
        $dateNow = new DateTime();
        return $dateEcheance < $dateNow;
    }

    public function getLibelleStatut()
    {
        $statuts = [
            'impayee' => 'Impayée',
            'payee' => 'Payée',
            'partiellement_payee' => 'Partiellement payée',
            'annulee' => 'Annulée',
            'en_retard' => 'En retard'
        ];
        return $statuts[$this->statut] ?? $this->statut;
    }

    public function getCouleurStatut()
    {
        $couleurs = [
            'impayee' => 'warning',
            'payee' => 'success',
            'partiellement_payee' => 'info',
            'annulee' => 'secondary',
            'en_retard' => 'danger'
        ];
        return $couleurs[$this->statut] ?? 'secondary';
    }

    public function genererNumeroFacture()
    {
        $annee = date('Y');
        $mois = date('m');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        return "FACT-{$annee}{$mois}-{$random}";
    }
}
?>