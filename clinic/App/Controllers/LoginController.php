<?php

namespace Eraasoft331\Oop;
use PDO;

use Eraasoft331\Oop\Validations;
use Eraasoft331\Oop\Login;

session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $data = [
        'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
        'password' => filter_input(INPUT_POST, 'password'),
    ];


    $validator2 = new Validations($data);
    $validator2->validators('email', 'email');
    $validator2->validators('email', 'required');
    $validator2->validators('password', 'required');

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$data['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC); 
    if ($validator2->isValidated()) {
        $User = Login::loginUser($pdo,$user['name'], $data['email'], $data['password']);
        if (!$User) {
            $_SESSION['errors'] = ['email' => 'Invalid email or password.'];
            header("Location: index.php?page=login");
            exit();
        }
        $_SESSION['user'] = $User;
        $_SESSION['success'] = "Login successful.";
        Login::LoginRule($user['role']);
    } else {
        $errors = $validator2->getErrors();
        $_SESSION['errors'] = $errors;
        header("Location: index.php?page=login");
        exit();
    }
}
