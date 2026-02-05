<?php
namespace Eraasoft331\Oop;
use PDO;
class Register
{
    private int $id;
    private string $name;
    private string $email;
    private string $phone;
    private string $password;
    private $role;



    public function __construct(int $id,string $name,string $phone, string $email, string $password,$role)
    {
        $this->id = $id;
        $this->phone =$phone;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }



    public static function registerUser(PDO $pdo ,string $name,string $phone, string $email, string $password , $role ): ?Register
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)");
        $success = $stmt->execute([$name, $email, $hashedPassword,$phone,$role ]);
        if ($success){
            $id = (int)$pdo->lastInsertId();
            return new self($id, $name, $phone, $email ,$hashedPassword,$role);
        }
        return null;
    }

    public static function getById(PDO $pdo, int $id): ?Register
    {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            return new self((int)$user['id'], $user['username'], $user['phone'], $user['email'],$user['password'],$user['role'] );
        }
        return null;
    }

    public static function getByEmail(PDO $pdo, string $email): ?Register
    {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            return new self((int)$user['id'], $user['name'], $user['phone'], $user['email'],$user['password'],$user['role'] );
        }
        return null;
    }

    public static function getNameById(PDO $pdo, int $id): ?string
    {
        $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ? $user['username'] : null;
    }

    public static function validateEmailUnique(PDO $pdo ,string $email): bool
    {
        $stmt = $pdo->query("SELECT email FROM users");
        $emails = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach($emails as $e){
            if($e['email'] === $email){
                return false;
            }
        }
        return true;
    }
    public static function validatePhoneUnique(PDO $pdo ,string $phone): bool
    {
        $stmt = $pdo->query("SELECT phone FROM users");
        $phones = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach($phones as $p){
            if($p['phone'] === $phone){
                return false;
            }
        }
        return true;
    }


    
}