<?php
require_once __DIR__ . '/../config/db.php';

class UserDao {
    public function getAll() {
        $db = Db::seConnecterBdd();
        $stmt = $db->query("
            SELECT u.*, r.name as role_name 
            FROM users u 
            LEFT JOIN roles r ON u.id_role = r.id_role 
            ORDER BY u.id_user
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            SELECT u.*, r.name as role_name 
            FROM users u 
            LEFT JOIN roles r ON u.id_role = r.id_role 
            WHERE u.id_user = :id
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($username, $password, $email, $id_role) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("
            INSERT INTO users (username, password, email, id_role) 
            VALUES (:u, :p, :e, :r)
        ");
        return $stmt->execute([
            'u' => $username,
            'p' => password_hash($password, PASSWORD_BCRYPT),
            'e' => $email,
            'r' => $id_role
        ]);
    }

    public function update($id, $username, $email, $id_role, $password = null) {
        $db = Db::seConnecterBdd();
        
        if ($password) {
            $stmt = $db->prepare("
                UPDATE users 
                SET username = :u, email = :e, id_role = :r, password = :p 
                WHERE id_user = :id
            ");
            return $stmt->execute([
                'id' => $id,
                'u' => $username,
                'e' => $email,
                'r' => $id_role,
                'p' => password_hash($password, PASSWORD_BCRYPT)
            ]);
        } else {
            $stmt = $db->prepare("
                UPDATE users 
                SET username = :u, email = :e, id_role = :r 
                WHERE id_user = :id
            ");
            return $stmt->execute([
                'id' => $id,
                'u' => $username,
                'e' => $email,
                'r' => $id_role
            ]);
        }
    }

    public function delete($id) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("DELETE FROM users WHERE id_user = :id");
        return $stmt->execute(['id' => $id]);
    }
}
?>