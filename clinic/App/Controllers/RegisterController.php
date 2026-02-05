<?php

namespace Eraasoft331\Oop;

use Eraasoft331\Oop\Register;

session_start();

$errors = [];
$success = false;



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'name' => filter_input(INPUT_POST, 'name'),
        'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
        'password' => filter_input(INPUT_POST, 'password'),
        'phone' => filter_input(INPUT_POST,'phone')
    ];


    $validator1 = new Validations($data);
    $validator1->validators('name', 'max');
    $validator1->validators('name', 'min');
    $validator1->validators('name', 'required');
    $validator1->validators('email', 'email');
    $validator1->validators('email', 'required');
    $validator1->validators('email', 'emailUnique');
    $validator1->validators('password', 'max');
    $validator1->validators('password', 'min');
    $validator1->validators('password', 'password');
    $validator1->validators('password', 'required');
    $validator1->validators("phone","phone");
    $validator1->validators("phone","required");
    $validator1->validators("phone","phoneUnique");
    



    if ($validator1->isValidated()) {
        $newUser = Register::registerUser($pdo, $data['name'], $data['phone'], $data['email'],$data['password'],'user');
        $_SESSION['user'] = $newUser;
        $_SESSION['success'] = "Registration successful.";
        header("Location: index.php?page=home");
        exit();
        
    } else {
        $errors = $validator1->getErrors();
        $_SESSION['errors'] = $errors;
        header("Location: index.php?page=register");
        exit();
    }
}
