<?php
class User {
    private $id_user;
    private $username;
    private $password;
    private $email;
    private $id_role;

    public function __construct($id_user = null, $username = "", $password = "", $email = "", $id_role = 0) {
        $this->id_user = $id_user;
        $this->username = $username;
        $this->setPassword($password); // Use setter to hash password
        $this->email = $email;
        $this->id_role = $id_role;
    }

    public function getIdUser() {
        return $this->id_user;
    }

    public function getUsername() {
        return $this->username;
    }

    public function getPassword() {
        return $this->password;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getIdRole() {
        return $this->id_role;
    }

    public function setUsername($username) {
        $this->username = $username;
    }

    public function setPassword($password) {
        if (!empty($password)) {
            $this->password = password_hash($password, PASSWORD_BCRYPT);
        }
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function setIdRole($id_role) {
        $this->id_role = $id_role;
    }

    public function verifyPassword($password) {
        return password_verify($password, $this->password);
    }

    public function toArray() {
        return [
            'id_user' => $this->id_user,
            'username' => $this->username,
            'email' => $this->email,
            'id_role' => $this->id_role
        ];
    }
}
?>