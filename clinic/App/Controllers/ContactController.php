<?php

namespace Eraasoft331\Oop;

use Eraasoft331\Oop\Contact;
use Eraasoft331\Oop\Validations;

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        'name' => filter_input(INPUT_POST, 'name'),
        'phone' => filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_NUMBER_INT),
        'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
        'subject' => filter_input(INPUT_POST, 'subject'),
        'message' => filter_input(INPUT_POST, 'message'),
    ];

    $validator3 = new Validations($data);
    $validator3->validators('name', 'max');
    $validator3->validators('name', 'min');
    $validator3->validators('name', 'required');
    $validator3->validators('email', 'email');
    $validator3->validators('email', 'required');
    $validator3->validators('subject', 'required');
    $validator3->validators('message', 'required');
    $validator3->validators("phone", "phone");
    $validator3->validators("phone", "required");
    $validator3->validators("phone", "phoneUnique");



    if ($validator3->isValidated()) {
        $newContact = Contact::createContact($pdo,  Register::getByEmail($pdo, $data['email'])->getId(), $data['name'],  $data['email'], $data['phone'], $data['subject'],  $data['message']);

        $_SESSION['success'] = "Message sent successfully";
        header("Location: index.php?page=home");
        exit();
    } else {
        $errors = $validator3->getErrors();
        $_SESSION['errors'] = $errors;
        header("Location: index.php?page=contact");
        exit();
    }
}
