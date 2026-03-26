<?php
require_once __DIR__ . '/../models/RoleDao.php';

class RoleController {
    private $roleDao;

    public function __construct() {
        $this->roleDao = new RoleDao();
    }

    public function index() {
        $roles = $this->roleDao->getAll();
        require __DIR__ . '/../views/roles/index.php';
    }

    public function create() {
        require __DIR__ . '/../views/roles/create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = htmlspecialchars($_POST['name']);

            if ($this->roleDao->create($name)) {
                $_SESSION['message'] = "Role created successfully!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Error creating role!";
                $_SESSION['message_type'] = "error";
            }
            header('Location: /roles');
            exit();
        }
    }

    public function edit($id) {
        $role = $this->roleDao->getById($id);
        
        if (!$role) {
            $_SESSION['message'] = "Role not found!";
            $_SESSION['message_type'] = "error";
            header('Location: /roles');
            exit();
        }
        
        require __DIR__ . '/../views/roles/edit.php';
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = htmlspecialchars($_POST['name']);

            if ($this->roleDao->update($id, $name)) {
                $_SESSION['message'] = "Role updated successfully!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Error updating role!";
                $_SESSION['message_type'] = "error";
            }
            header('Location: /roles');
            exit();
        }
    }

    public function delete($id) {
        try {
            if ($this->roleDao->delete($id)) {
                $_SESSION['message'] = "Role deleted successfully!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Error deleting role!";
                $_SESSION['message_type'] = "error";
            }
        } catch (Exception $e) {
            $_SESSION['message'] = $e->getMessage();
            $_SESSION['message_type'] = "error";
        }
        header('Location: /roles');
        exit();
    }
}
?>