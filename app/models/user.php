<?php
require_once '../../classes/User.php';
require_once '../../app/config/db.php';

class UserModel {
    public function loadUserById($id) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("SELECT * FROM users WHERE id_user = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();

        if ($data) {
            return new User(
                $data['id_user'],
                $data['username'],
                $data['password'],
                $data['email'],
                $data['id_role']
            );
        }
        return null;
    }
}
?>
