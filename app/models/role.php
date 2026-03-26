<?php
class Role {
    private $id_role;
    private $name;

    public function __construct($id_role = null, $name = "") {
        $this->id_role = $id_role;
        $this->name = $name;
    }

    public function getIdRole() {
        return $this->id_role;
    }

    public function getName() {
        return $this->name;
    }

    public function setName($name) {
        $this->name = $name;
    }

    public function toArray() {
        return [
            'id_role' => $this->id_role,
            'name' => $this->name
        ];
    }
}
?>