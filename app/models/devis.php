<?php
/**
 * Classe Devis - Modèle pour la gestion des devis dans l'ERP
 *
 * @property int $id_devis
 * @property string $intitule
 * @property float $montant_ht
 * @property float $tva
 * @property float $montant_ttc
 * @property string $date_creation
 * @property string $date_validite
 * @property string $statut
 * @property int $id_user
 * @property int $id_vehicule
 * @property int $id_prospect
 * @property string $adresse_user
 * @property string $telephone_user
 * @property string $email_user
 * @property string $numero_siret_user
 */
class Devis
{
    private $id_devis;
    private $intitule;
    private $montant_ht;
    private $tva;
    private $montant_ttc;
    private $date_creation;
    private $date_validite;
    private $statut;
    private $id_user;
    private $id_vehicule;
    private $id_prospect;
    private $adresse_user;
    private $telephone_user;
    private $email_user;
    private $numero_siret_user;

    public function __construct(
        $id_devis = null,
        $intitule = "",
        $montant_ht = 0.0,
        $tva = 20.0,
        $montant_ttc = 0.0,
        $date_creation = "",
        $date_validite = "",
        $statut = "en_attente",
        $id_user = null,
        $id_vehicule = null,
        $id_prospect = null,
        $adresse_user = "",
        $telephone_user = "",
        $email_user = "",
        $numero_siret_user = ""
    ) {
        $this->id_devis = $id_devis;
        $this->intitule = $intitule;
        $this->montant_ht = $montant_ht;
        $this->tva = $tva;
        $this->montant_ttc = $montant_ttc;
        $this->date_creation = $date_creation;
        $this->date_validite = $date_validite;
        $this->statut = $statut;
        $this->id_user = $id_user;
        $this->id_vehicule = $id_vehicule;
        $this->id_prospect = $id_prospect;
        $this->adresse_user = $adresse_user;
        $this->telephone_user = $telephone_user;
        $this->email_user = $email_user;
        $this->numero_siret_user = $numero_siret_user;
    }

    // ==================== GETTERS ====================
    public function getIdDevis() { return $this->id_devis; }
    public function getIntitule() { return $this->intitule; }
    public function getMontantHt() { return $this->montant_ht; }
    public function getTva() { return $this->tva; }
    public function getMontantTtc() { return $this->montant_ttc; }
    public function getDateCreation() { return $this->date_creation; }
    public function getDateValidite() { return $this->date_validite; }
    public function getStatut() { return $this->statut; }
    public function getIdUser() { return $this->id_user; }
    public function getIdVehicule() { return $this->id_vehicule; }
    public function getIdProspect() { return $this->id_prospect; }
    public function getAdresseUser() { return $this->adresse_user; }
    public function getTelephoneUser() { return $this->telephone_user; }
    public function getEmailUser() { return $this->email_user; }
    public function getNumeroSiretUser() { return $this->numero_siret_user; }

    // ==================== SETTERS ====================
    public function setIntitule($intitule) { $this->intitule = $intitule; }
    public function setMontantHt($montant_ht) { $this->montant_ht = $montant_ht; }
    public function setTva($tva) { $this->tva = $tva; }
    public function setMontantTtc($montant_ttc) { $this->montant_ttc = $montant_ttc; }
    public function setDateCreation($date_creation) { $this->date_creation = $date_creation; }
    public function setDateValidite($date_validite) { $this->date_validite = $date_validite; }
    public function setStatut($statut) { $this->statut = $statut; }
    public function setIdUser($id_user) { $this->id_user = $id_user; }
    public function setIdVehicule($id_vehicule) { $this->id_vehicule = $id_vehicule; }
    public function setIdProspect($id_prospect) { $this->id_prospect = $id_prospect; }
    public function setAdresseUser($adresse_user) { $this->adresse_user = $adresse_user; }
    public function setTelephoneUser($telephone_user) { $this->telephone_user = $telephone_user; }
    public function setEmailUser($email_user) { $this->email_user = $email_user; }
    public function setNumeroSiretUser($numero_siret_user) { $this->numero_siret_user = $numero_siret_user; }

    // ==================== MÉTHODES UTILITAIRES ====================
    public function toArray()
    {
        return [
            'id_devis' => $this->id_devis,
            'intitule' => $this->intitule,
            'montant_ht' => $this->montant_ht,
            'tva' => $this->tva,
            'montant_ttc' => $this->montant_ttc,
            'date_creation' => $this->date_creation,
            'date_validite' => $this->date_validite,
            'statut' => $this->statut,
            'id_user' => $this->id_user,
            'id_vehicule' => $this->id_vehicule,
            'id_prospect' => $this->id_prospect,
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

    public function estValide()
    {
        if ($this->statut !== 'valide') {
            return false;
        }
        $dateValidite = DateTime::createFromFormat('Y-m-d', $this->date_validite);
        $dateNow = new DateTime();
        return $dateValidite >= $dateNow;
    }

    public function getLibelleStatut()
    {
        $statuts = [
            'en_attente' => 'En attente',
            'valide' => 'Validé',
            'refuse' => 'Refusé',
            'expire' => 'Expiré',
            'annule' => 'Annulé'
        ];
        return $statuts[$this->statut] ?? $this->statut;
    }

    public function getCouleurStatut()
    {
        $couleurs = [
            'en_attente' => 'warning',
            'valide' => 'success',
            'refuse' => 'danger',
            'expire' => 'secondary',
            'annule' => 'dark'
        ];
        return $couleurs[$this->statut] ?? 'secondary';
    }
}
?>
