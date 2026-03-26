<?php

class Vehicule
{
    private $id_vehicule;
    private $type;
    private $marque;
    private $modele;
    private $couleur;
    private $kilometrage;
    private $puissance;
    private $transmission;
    private $energie;
    private $date_creation;
    private $date_modification;

    public function __construct(
        $id_vehicule = null,
        $type = "",
        $marque = "",
        $modele = "",
        $couleur = "Noir",
        $kilometrage = 0,
        $puissance = 50,
        $transmission = "Manuelle",
        $energie = "Thermique"
    ) {
        $this->id_vehicule = $id_vehicule;
        $this->type = $type;
        $this->marque = $marque;
        $this->modele = $modele;
        $this->couleur = $couleur;
        $this->kilometrage = $kilometrage;
        $this->puissance = $puissance;
        $this->transmission = $transmission;
        $this->energie = $energie;
    }

    // Getters
    public function getIdVehicule()
    {
        return $this->id_vehicule;
    }

    public function getType()
    {
        return $this->type;
    }

    public function getMarque()
    {
        return $this->marque;
    }

    public function getModele()
    {
        return $this->modele;
    }

    public function getCouleur()
    {
        return $this->couleur;
    }

    public function getKilometrage()
    {
        return $this->kilometrage;
    }

    public function getPuissance()
    {
        return $this->puissance;
    }

    public function getTransmission()
    {
        return $this->transmission;
    }

    public function getEnergie()
    {
        return $this->energie;
    }

    public function getDateCreation()
    {
        return $this->date_creation;
    }

    public function getDateModification()
    {
        return $this->date_modification;
    }

    // Setters
    public function setType($type)
    {
        $this->type = $type;
    }

    public function setMarque($marque)
    {
        $this->marque = $marque;
    }

    public function setModele($modele)
    {
        $this->modele = $modele;
    }

    public function setCouleur($couleur)
    {
        $this->couleur = $couleur;
    }

    public function setKilometrage($kilometrage)
    {
        $this->kilometrage = $kilometrage;
    }

    public function setPuissance($puissance)
    {
        $this->puissance = $puissance;
    }

    public function setTransmission($transmission)
    {
        $this->transmission = $transmission;
    }

    public function setEnergie($energie)
    {
        $this->energie = $energie;
    }

    public function toArray()
    {
        return [
            'id_vehicule' => $this->id_vehicule,
            'type' => $this->type,
            'marque' => $this->marque,
            'modele' => $this->modele,
            'couleur' => $this->couleur,
            'kilometrage' => $this->kilometrage,
            'puissance' => $this->puissance,
            'transmission' => $this->transmission,
            'energie' => $this->energie,
            'date_creation' => $this->date_creation,
            'date_modification' => $this->date_modification
        ];
    }
}

?>
