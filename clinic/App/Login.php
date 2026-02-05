<?php
namespace Eraasoft331\Oop;
use PDO;
class Login
{
    private int $id;
    private string $name;
    private string $email;
    private string $password;
    private string $phone;

    private string $role ;

    public function __construct(int $id, string $name,string $email,string $phone , string $password)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->phone = $phone;
    }

    public function getId(): int
    {
        return $this->id;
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
    public function getRole(): string
    {
        return $this->role;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public static function loginUser(PDO $pdo ,string $name,string $email, string $password): ?Login
    {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            return new self((int)$user['id'],$user['name'], $user['email'], $user['phone'],$user['password']);
        }
        return null;
    }

    public static function LoginRule($role)
    {
        switch($role)
        {
            case 'user':
                header("Location: index.php?page=home");
                break;
            // Admin Role is here
            // case 'admin':
            //     header("Location: ");
        }
    }

}