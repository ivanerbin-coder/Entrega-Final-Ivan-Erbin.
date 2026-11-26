<?php
declare(strict_types=1);

require_once __DIR__ . '/../Repositories/UserRepository.php';

final class AuthService
{
    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    public function login(string $email, string $password): array
    {
        $email = trim($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            throw new InvalidArgumentException('Ingresa un correo electrónico y contraseña válidos.');
        }

        $user = $this->users->findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            throw new RuntimeException('Credenciales incorrectas.');
        }

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        return $user;
    }

    public function register(string $name, string $email, string $password): int
    {
        $name = trim($name);
        $email = trim($email);

        if (mb_strlen($name) < 2) {
            throw new InvalidArgumentException('El nombre debe tener al menos 2 caracteres.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('El correo electrónico no es válido.');
        }
        if (mb_strlen($password) < 6) {
            throw new InvalidArgumentException('La contraseña debe tener al menos 6 caracteres.');
        }
        if ($this->users->findByEmail($email) !== null) {
            throw new RuntimeException('Ya existe una cuenta registrada con ese correo.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $id = $this->users->create($name, $email, $hash);

        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;

        return $id;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public function currentUserId(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public function requireLogin(): int
    {
        $uid = $this->currentUserId();
        if ($uid === null) {
            header('Location: login.php');
            exit;
        }
        return $uid;
    }
}
