<?php
require_once __DIR__ . '/../models/UserDao.php';
require_once __DIR__ . '/../models/RoleDao.php';

class UserController {
    private $userDao;
    private $roleDao;

    public function __construct() {
        $this->userDao = new UserDao();
        $this->roleDao = new RoleDao();
    }

    public function index() {
        $users = $this->userDao->getAll();
        require __DIR__ . '/../views/users/index.php';
    }

    public function create() {
        $roles = $this->roleDao->getAll();
        require __DIR__ . '/../views/users/create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = htmlspecialchars($_POST['username']);
            $password = $_POST['password'];
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $id_role = (int)$_POST['id_role'];

            if ($this->userDao->create($username, $password, $email, $id_role)) {
                $_SESSION['message'] = "User created successfully!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Error creating user!";
                $_SESSION['message_type'] = "error";
            }
            header('Location: /users');
            exit();
        }
    }

    public function edit($id) {
        $user = $this->userDao->getById($id);
        $roles = $this->roleDao->getAll();
        
        if (!$user) {
            $_SESSION['message'] = "User not found!";
            $_SESSION['message_type'] = "error";
            header('Location: /users');
            exit();
        }
        
        require __DIR__ . '/../views/users/edit.php';
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = htmlspecialchars($_POST['username']);
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $id_role = (int)$_POST['id_role'];
            $password = !empty($_POST['password']) ? $_POST['password'] : null;

            if ($this->userDao->update($id, $username, $email, $id_role, $password)) {
                $_SESSION['message'] = "User updated successfully!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Error updating user!";
                $_SESSION['message_type'] = "error";
            }
            header('Location: /users');
            exit();
        }
    }

    public function delete($id) {
        if ($this->userDao->delete($id)) {
            $_SESSION['message'] = "User deleted successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error deleting user!";
            $_SESSION['message_type'] = "error";
        }
        header('Location: /users');
        exit();
    }
}
?>