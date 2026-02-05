<?php
namespace Eraasoft331\Oop;

require_once __DIR__ . "/vendor/autoload.php";
require_once __DIR__ . "/config.php";
use Eraasoft331\Oop\Database;
$pdo = Database::getInstance($config)->getConnection();

$page = $_GET['page'] ?? 'home';

$pageTitle = match ($page) {
    'home' => 'Home',
    'register' => 'Register',
    'majors' => 'Majors',
    'login' => 'Login',
    'contact' => 'Contact Us',
    "doctors" => "Doctors",
    default => 'Page Not Found',
};

switch ($page) {
    case 'register':
        require_once __DIR__ . "/views/register.php";
        break;
    case 'home':
        require_once __DIR__ . "/views/home.php";
        break;
    case 'majors':
        require_once __DIR__ . "/views/majors.php";
        break;
    case 'login':
        require_once __DIR__ . "/views/login.php";
        break;
    case "contact":
        require_once __DIR__ . "/views/contact.php";
        break;
    case "RegisterController":
        require_once __DIR__ . "/App/Controllers/RegisterController.php";
        break;
    case "logout":
        require_once __DIR__ . "/logout.php";
        break;
    case "LoginController":
        require_once __DIR__ . "/App/Controllers/LoginController.php";
        break;
    case "ContactController":
        require_once __DIR__ . "/App/Controllers/ContactController.php";
        break;
    case "doctors":
        require_once __DIR__ . "/doctors/index.php";
        break;
    
    default:
        require_once __DIR__ . "/views/home.php";
        break;
}

