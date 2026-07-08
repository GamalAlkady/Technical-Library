<?php

namespace Tests\Feature;

use Library\Database;
use Library\Repository\BookRepository;
use Library\Repository\CategoryRepository;
use PHPUnit\Framework\TestCase;

class BookCrudTest extends TestCase
{
    private static Database $db;
    private BookRepository $books;
    private CategoryRepository $categories;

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
        $this->books = new BookRepository(self::$db);
        $this->categories = new CategoryRepository(self::$db);
        self::$db->query('DELETE FROM books');
        self::$db->query('DELETE FROM categories');
    }

    public static function tearDownAfterClass(): void
    {
        self::$db->query('DROP TABLE IF EXISTS books');
        self::$db->query('DROP TABLE IF EXISTS categories');
    }

    public function test_create_book(): void
    {
        $catId = $this->categories->create('Test Category', 'test.png');
        $bookId = $this->books->create('Test Book', 'Test Author', 'img.png', 'book.pdf', $catId);

        $book = $this->books->findById($bookId);
        $this->assertNotNull($book);
        $this->assertEquals('Test Book', $book->name);
        $this->assertEquals('Test Author', $book->author);
        $this->assertEquals($catId, $book->categoryId);
    }

    public function test_delete_book(): void
    {
        $catId = $this->categories->create('Test Category', 'test.png');
        $bookId = $this->books->create('Delete Me', 'Author', 'img.png', 'book.pdf', $catId);

        $this->assertNotNull($this->books->findById($bookId));
        $this->books->delete($bookId);
        $this->assertNull($this->books->findById($bookId));
    }

    public function test_count_books(): void
    {
        $catId = $this->categories->create('Test Category', 'test.png');
        $this->assertEquals(0, $this->books->countAll());

        $this->books->create('Book 1', 'Author', 'img.png', 'book.pdf', $catId);
        $this->books->create('Book 2', 'Author', 'img.png', 'book.pdf', $catId);
        $this->assertEquals(2, $this->books->countAll());
    }

    public function test_find_all_pagination(): void
    {
        $catId = $this->categories->create('Test Category', 'test.png');

        for ($i = 1; $i <= 5; $i++) {
            $this->books->create("Book {$i}", 'Author', 'img.png', 'book.pdf', $catId);
        }

        $page1 = $this->books->findAll(1, 3);
        $this->assertCount(3, $page1);

        $page2 = $this->books->findAll(2, 3);
        $this->assertCount(2, $page2);
    }

    public function test_filter_by_category(): void
    {
        $catA = $this->categories->create('Category A', 'a.png');
        $catB = $this->categories->create('Category B', 'b.png');

        $this->books->create('Book A1', 'Author', 'img.png', 'book.pdf', $catA);
        $this->books->create('Book A2', 'Author', 'img.png', 'book.pdf', $catA);
        $this->books->create('Book B1', 'Author', 'img.png', 'book.pdf', $catB);

        $catABooks = $this->books->findAll(1, 10, $catA);
        $this->assertCount(2, $catABooks);

        $catBBooks = $this->books->findAll(1, 10, $catB);
        $this->assertCount(1, $catBBooks);
    }
}
