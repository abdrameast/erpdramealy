<?php
/**
 * Classe Client
 * Représente un client dans le système ERP
 */
class Client
{
    private $id_client;
    private $nom;
    private $prenom;
    private $email;
    private $telephone;
    private $adresse;
    private $entreprise;
    private $date_creation;
    private $date_modification;

    public function __construct(
        $id_client = null,
        $nom = "",
        $prenom = "",
        $email = "",
        $telephone = "",
        $adresse = "",
        $entreprise = ""
    ) {
        $this->id_client = $id_client;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->telephone = $telephone;
        $this->adresse = $adresse;
        $this->entreprise = $entreprise;
    }

    // GETTERS
    public function getIdClient() { return $this->id_client; }
    public function getNom() { return $this->nom; }
    public function getPrenom() { return $this->prenom; }
    public function getEmail() { return $this->email; }
    public function getTelephone() { return $this->telephone; }
    public function getAdresse() { return $this->adresse; }
    public function getEntreprise() { return $this->entreprise; }
    public function getDateCreation() { return $this->date_creation; }
    public function getDateModification() { return $this->date_modification; }

    // SETTERS
    public function setNom($nom) { $this->nom = htmlspecialchars(trim($nom)); }
    public function setPrenom($prenom) { $this->prenom = htmlspecialchars(trim($prenom)); }
    public function setEmail($email) { $this->email = htmlspecialchars(trim($email)); }
    public function setTelephone($telephone) { $this->telephone = htmlspecialchars(trim($telephone)); }
    public function setAdresse($adresse) { $this->adresse = htmlspecialchars(trim($adresse)); }
    public function setEntreprise($entreprise) { $this->entreprise = htmlspecialchars(trim($entreprise)); }

    public function toArray()
    {
        return [
            'id_client' => $this->id_client,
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