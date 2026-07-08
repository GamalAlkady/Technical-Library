<?php

namespace Library\Repository;

use Library\Database;
use Library\Models\Book;

class BookRepository
{
    public function __construct(
        private Database $db,
    ) {}

    public function findAll(int $page = 1, int $perPage = 12, ?int $categoryId = null): array
    {
        $offset = ($page - 1) * $perPage;
        $params = [];
        $where = '';

        if ($categoryId !== null) {
            $where = 'WHERE b.category_id = ?';
            $params[] = $categoryId;
        }

        $rows = $this->db->fetchAll(
            "SELECT b.*, c.name AS category_name
             FROM books b
             JOIN categories c ON b.category_id = c.id
             {$where}
             ORDER BY b.created_at DESC
             LIMIT ? OFFSET ?",
            [...$params, $perPage, $offset]
        );

        return array_map(fn($row) => $this->hydrate($row), $rows);
    }

    public function countAll(?int $categoryId = null): int
    {
        $where = '';
        $params = [];

        if ($categoryId !== null) {
            $where = 'WHERE category_id = ?';
            $params[] = $categoryId;
        }

        $row = $this->db->fetch(
            "SELECT COUNT(*) AS count FROM books {$where}",
            $params
        );

        return (int) ($row['count'] ?? 0);
    }

    public function findById(int $id): ?Book
    {
        $row = $this->db->fetch(
            'SELECT b.*, c.name AS category_name
             FROM books b
             JOIN categories c ON b.category_id = c.id
             WHERE b.id = ?',
            [$id]
        );

        return $row ? $this->hydrate($row) : null;
    }

    public function create(string $name, string $author, string $img, string $file, int $categoryId): int
    {
        return $this->db->insert('books', [
            'name' => $name,
            'author' => $author,
            'img' => $img,
            'file' => $file,
            'category_id' => $categoryId,
        ]);
    }

    public function delete(int $id): bool
    {
        return $this->db->delete('books', 'id = ?', [$id]) > 0;
    }

    public function getFilePaths(int $id): ?array
    {
        $row = $this->db->fetch(
            'SELECT img, file FROM books WHERE id = ?',
            [$id]
        );

        return $row ? ['img' => $row['img'], 'file' => $row['file']] : null;
    }

    private function hydrate(array $row): Book
    {
        return new Book(
            id: (int) $row['id'],
            name: $row['name'],
            author: $row['author'],
            img: $row['img'],
            file: $row['file'],
            categoryId: (int) $row['category_id'],
            createdAt: $row['created_at'],
            categoryName: $row['category_name'] ?? null,
        );
    }
}
