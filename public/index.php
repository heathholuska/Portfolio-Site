<?php
// public/index.php

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? null;

require_once '../app/controllers/MainController.php';
$controller = new MainController();

// Route form submissions to the submitContact method
if ($action === 'submitContact') {
    $controller->submitContact();
} 
// Otherwise, load the home page
elseif ($page === 'home') {
    $controller->index();
} else {
    echo "404 - Page Not Found";
}
?>