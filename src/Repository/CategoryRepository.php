<?php

namespace Library\Repository;

use Library\Database;
use Library\Models\Category;

class CategoryRepository
{
    public function __construct(
        private Database $db,
    ) {}

    public function findAll(): array
    {
        $rows = $this->db->fetchAll(
            'SELECT c.*, COUNT(b.id) AS number_books
             FROM categories c
             LEFT JOIN books b ON c.id = b.category_id
             GROUP BY c.id
             ORDER BY c.id DESC'
        );

        return array_map(fn($row) => $this->hydrate($row), $rows);
    }

    public function findLatest(int $limit = 3): array
    {
        $rows = $this->db->fetchAll(
            'SELECT * FROM categories ORDER BY id DESC LIMIT ?',
            [$limit]
        );

        return array_map(fn($row) => $this->hydrate($row), $rows);
    }

    public function findById(int $id): ?Category
    {
        $row = $this->db->fetch(
            'SELECT * FROM categories WHERE id = ?',
            [$id]
        );

        return $row ? $this->hydrate($row) : null;
    }

    public function create(string $name, string $img): int
    {
        return $this->db->insert('categories', [
            'name' => $name,
            'img' => $img,
        ]);
    }

    public function delete(int $id): bool
    {
        return $this->db->delete('categories', 'id = ?', [$id]) > 0;
    }

    public function getImagePath(int $id): ?string
    {
        $row = $this->db->fetch(
            'SELECT img FROM categories WHERE id = ?',
            [$id]
        );

        return $row['img'] ?? null;
    }

    private function hydrate(array $row): Category
    {
        return new Category(
            id: (int) $row['id'],
            name: $row['name'],
            img: $row['img'] ?? '',
            numberBooks: (int) ($row['number_books'] ?? 0),
        );
    }
}
