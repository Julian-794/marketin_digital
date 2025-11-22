<?php
session_start();

// Cargar configuración y controladores
require_once '../app/config/Database.php';
require_once '../app/controllers/AuthController.php';
require_once '../app/controllers/HomeController.php';

// Inicializar Base de Datos
$database = new Database();
$db = $database->getConnection();

// Router Básico
$action = isset($_GET['action']) ? $_GET['action'] : 'home';

switch ($action) {
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;
        
    case 'login':
        $controller = new AuthController($db);
        $controller->login();
        break;
        
    case 'register':
        $controller = new AuthController($db);
        $controller->register();
        break;
        
    case 'dashboard':
        $controller = new HomeController();
        $controller->dashboard();
        break;
        
    case 'logout':
        $controller = new AuthController($db);
        $controller->logout();
        break;
        
    default:
        $controller = new HomeController();
        $controller->index();
        break;
}
?>