<?php

namespace Tests\Feature;

use Library\Database;
use Library\Repository\BookRepository;
use Library\Repository\CategoryRepository;
use PHPUnit\Framework\TestCase;

class CategoryCrudTest extends TestCase
{
    private static Database $db;
    private CategoryRepository $categories;
    private BookRepository $books;

    public static function setUpBeforeClass(): void
    {
        $config = [
            'driver' => 'mysql',
            'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
            'port' => $_ENV['DB_PORT'] ?? '3306',
            'database' => $_ENV['DB_DATABASE'] ?? 'library_test',
            'username' => $_ENV['DB_USERNAME'] ?? 'root',
            'password' => $_ENV['DB_PASSWORD'] ?? '',
            'charset' => 'utf8mb4',
            'options' => [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES => false,
            ],
        ];

        self::$db = Database::connect($config);

        self::$db->query('CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            img TEXT DEFAULT NULL
        ) ENGINE=InnoDB');

        self::$db->query('CREATE TABLE IF NOT EXISTS books (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            img TEXT NOT NULL,
            file TEXT NOT NULL,
            author VARCHAR(255) NOT NULL,
            category_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB');
    }

    protected function setUp(): void
    {
        $this->categories = new CategoryRepository(self::$db);
        $this->books = new BookRepository(self::$db);
        self::$db->query('DELETE FROM books');
        self::$db->query('DELETE FROM categories');
    }

    public static function tearDownAfterClass(): void
    {
        self::$db->query('DROP TABLE IF EXISTS books');
        self::$db->query('DROP TABLE IF EXISTS categories');
    }

    public function test_create_category(): void
    {
        $id = $this->categories->create('PHP', 'php.png');
        $category = $this->categories->findById($id);

        $this->assertNotNull($category);
        $this->assertEquals('PHP', $category->name);
        $this->assertEquals('php.png', $category->img);
    }

    public function test_delete_category(): void
    {
        $id = $this->categories->create('Temp', 'temp.png');
        $this->assertNotNull($this->categories->findById($id));
        $this->categories->delete($id);
        $this->assertNull($this->categories->findById($id));
    }

    public function test_find_latest(): void
    {
        $this->categories->create('Cat 1', '1.png');
        $this->categories->create('Cat 2', '2.png');
        $this->categories->create('Cat 3', '3.png');
        $this->categories->create('Cat 4', '4.png');

        $latest = $this->categories->findLatest(3);
        $this->assertCount(3, $latest);
    }

    public function test_book_count(): void
    {
        $catId = $this->categories->create('Popular', 'pop.png');
        $this->books->create('Book 1', 'A', 'i.png', 'f.pdf', $catId);
        $this->books->create('Book 2', 'A', 'i.png', 'f.pdf', $catId);

        $allCategories = $this->categories->findAll();
        $popular = array_filter($allCategories, fn($c) => $c->id === $catId);
        $popular = reset($popular);

        $this->assertNotFalse($popular);
        $this->assertEquals(2, $popular->numberBooks);
    }
}
