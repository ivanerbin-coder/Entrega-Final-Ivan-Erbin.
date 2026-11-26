<?php
declare(strict_types=1);

require_once __DIR__ . '/../Services/AuthService.php';

final class AuthController
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    public function handleLogin(array $post): ?string
    {
        try {
            $this->auth->login((string) ($post['email'] ?? ''), (string) ($post['password'] ?? ''));
            header('Location: index.php');
            exit;
        } catch (Throwable $e) {
            return $e->getMessage();
        }
    }

    public function handleRegister(array $post): ?string
    {
        try {
            $this->auth->register(
                (string) ($post['name'] ?? ''),
                (string) ($post['email'] ?? ''),
                (string) ($post['password'] ?? '')
            );
            header('Location: index.php');
            exit;
        } catch (Throwable $e) {
            return $e->getMessage();
        }
    }

    public function handleLogout(): void
    {
        $this->auth->logout();
        header('Location: index.php');
        exit;
    }
}
