<?php
/**
 * Classe Prospect
 * Représente un prospect dans le système ERP (entité du domaine)
 * 
 * @property int|null $id_prospect
 * @property string $nom
 * @property string $prenom
 * @property string $email
 * @property string $telephone
 * @property string $adresse
 * @property string $entreprise
 * @property string|null $date_creation
 * @property string|null $date_modification
 */

class Prospect
{
    private $id_prospect;
    private $nom;
    private $prenom;
    private $email;
    private $telephone;
    private $adresse;
    private $entreprise;
    private $date_creation;
    private $date_modification;

    /**
     * Constructeur
     */
    public function __construct(
        $id_prospect = null,
        $nom = "",
        $prenom = "",
        $email = "",
        $telephone = "",
        $adresse = "",
        $entreprise = ""
    ) {
        $this->id_prospect = $id_prospect;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->telephone = $telephone;
        $this->adresse = $adresse;
        $this->entreprise = $entreprise;
    }

    // -------------------- GETTERS --------------------

    public function getIdProspect()
    {
        return $this->id_prospect;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function getPrenom()
    {
        return $this->prenom;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getTelephone()
    {
        return $this->telephone;
    }

    public function getAdresse()
    {
        return $this->adresse;
    }

    public function getEntreprise()
    {
        return $this->entreprise;
    }

    public function getDateCreation()
    {
        return $this->date_creation;
    }

    public function getDateModification()
    {
        return $this->date_modification;
    }

    // -------------------- SETTERS --------------------

    public function setNom($nom)
    {
        $this->nom = htmlspecialchars(trim($nom));
    }

    public function setPrenom($prenom)
    {
        $this->prenom = htmlspecialchars(trim($prenom));
    }

    public function setEmail($email)
    {
        $this->email = htmlspecialchars(trim($email));
    }

    public function setTelephone($telephone)
    {
        $this->telephone = htmlspecialchars(trim($telephone));
    }

    public function setAdresse($adresse)
    {
        $this->adresse = htmlspecialchars(trim($adresse));
    }

    public function setEntreprise($entreprise)
    {
        $this->entreprise = htmlspecialchars(trim($entreprise));
    }

    // -------------------- MÉTHODES UTILITAIRES --------------------

    /**
     * Convertit l’objet Prospect en tableau associatif.
     */
    public function toArray()
    {
        return [
            'id_prospect' => $this->id_prospect,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'adresse' => $this->adresse,
            'entreprise' => $this->entreprise,
            'date_creation' => $this->date_creation,
            'date_modification' => $this->date_modification
        ];
    }
}
?>
