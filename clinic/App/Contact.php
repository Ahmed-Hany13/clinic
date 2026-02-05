<?php

namespace Eraasoft331\Oop;

use PDO;

class Contact
{
    private int $id;
    private int $userId;
    private string $name;
    private string $email;
    private string $phone;
    private string $subject;
    private  $message;
    public function __construct(int $id,int $userId, string $name, string $email,string $phone, string $subject, string $message)
    {
        $this->id = $id;
        $this->userId = $userId;
        $this->name = $name;
        $this->phone = $phone;
        $this->email = $email;
        $this->subject = $subject;
        $this->message = $message;
    }
    public function getId(): int
    {
        return $this->userId;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getSubject(): string
    {
        return $this->subject;
    }
    public function getMessage(): string
    {
        return $this->message;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public static function createContact(PDO $pdo, int $userId,string $name, string $email, string $phone, string $subject, string $message): ?Contact
    {
        $stmt = $pdo->prepare("INSERT INTO contacts (user_id, user_name, user_email,user_phone, subject, message) VALUES (?, ?, ?, ?, ?, ?)");
        $success = $stmt->execute([$userId,$name, $email, $phone, $subject, $message]);
        if ($success) {
            $id = $pdo->lastInsertId();
            return new self((int)$id,(int)$userId, $name,  $email, $phone,$subject, $message);
        }
        return null;
    }

    
}
