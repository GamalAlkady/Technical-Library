<?php

namespace Library\Repository;

use Library\Database;
use Library\Models\User;

class UserRepository
{
    public function __construct(
        private Database $db,
    ) {}

    public function findByUsername(string $username): ?User
    {
        $row = $this->db->fetch(
            'SELECT * FROM users WHERE username = ?',
            [$username]
        );

        if ($row === null) {
            return null;
        }

        return new User(
            id: (int) $row['id'],
            username: $row['username'],
            password: $row['pass'],
        );
    }

    public function findById(int $id): ?User
    {
        $row = $this->db->fetch(
            'SELECT * FROM users WHERE id = ?',
            [$id]
        );

        if ($row === null) {
            return null;
        }

        return new User(
            id: (int) $row['id'],
            username: $row['username'],
        );
    }

    public function create(string $username, string $hashedPassword): int
    {
        return $this->db->insert('users', [
            'username' => $username,
            'pass' => $hashedPassword,
        ]);
    }
}
