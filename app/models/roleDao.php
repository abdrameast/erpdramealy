<?php
require_once __DIR__ . '/../config/db.php';

class RoleDao {
    public function getAll() {
        $db = Db::seConnecterBdd();
        $stmt = $db->query("SELECT * FROM roles ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("SELECT * FROM roles WHERE id_role = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("INSERT INTO roles (name) VALUES (:name)");
        return $stmt->execute(['name' => $name]);
    }

    public function update($id, $name) {
        $db = Db::seConnecterBdd();
        $stmt = $db->prepare("UPDATE roles SET name = :name WHERE id_role = :id");
        return $stmt->execute([
            'id' => $id,
            'name' => $name
        ]);
    }

    public function delete($id) {
        $db = Db::seConnecterBdd();
        
        // Check if any users are using this role
        $checkStmt = $db->prepare("SELECT COUNT(*) as user_count FROM users WHERE id_role = :id");
        $checkStmt->execute(['id' => $id]);
        $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['user_count'] > 0) {
            throw new Exception("Cannot delete role: there are users assigned to this role.");
        }
        
        $stmt = $db->prepare("DELETE FROM roles WHERE id_role = :id");
        return $stmt->execute(['id' => $id]);
    }
}
?>