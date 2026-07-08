<?php

namespace Library\Services;

use Library\Repository\UserRepository;
use Library\Session;

class AuthService
{
    public function __construct(
        private UserRepository $users,
        private Session $session,
    ) {}

    public function register(string $username, string $password): array
    {
        $existing = $this->users->findByUsername($username);
        if ($existing !== null) {
            return ['success' => false, 'error' => 'Username already exists.'];
        }

        if (strlen($username) < 3) {
            return ['success' => false, 'error' => 'Username must be at least 3 characters.'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'error' => 'Password must be at least 6 characters.'];
        }

        $hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $userId = $this->users->create($username, $hashed);

        $this->session->set('user_id', $userId);
        $this->session->set('username', $username);
        $this->session->regenerate();

        return ['success' => true];
    }

    public function login(string $username, string $password): array
    {
        $user = $this->users->findByUsername($username);

        if ($user === null || !password_verify($password, $user->password)) {
            return ['success' => false, 'error' => 'Invalid username or password.'];
        }

        $this->session->set('user_id', $user->id);
        $this->session->set('username', $user->username);
        $this->session->regenerate();

        return ['success' => true];
    }

    public function logout(): void
    {
        $this->session->destroy();
    }

    public function isAuthenticated(): bool
    {
        return $this->session->has('user_id');
    }

    public function currentUserId(): ?int
    {
        return $this->session->get('user_id');
    }

    public function currentUsername(): ?string
    {
        return $this->session->get('username');
    }
}
