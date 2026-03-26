<?php
// Simple test script to run the UserController index method
require_once '../app/controllers/UserController.php';

$controller = new UserController();
$controller->index(); // This will set $users and include the view
?>
