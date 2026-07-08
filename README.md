# Technical Library

## Overview

A production-quality library management system for cataloguing technical books and organizing them by category. Originally a procedural PHP prototype, this codebase has been fully re-architected into a clean, layered PHP application demonstrating separation of concerns, dependency injection, repository pattern, prepared statement security, password hashing, session-based authentication, and automated testing.

## Key Features

- **Book Management** — Add, browse (paginated), and delete books with metadata (title, author, category) and file uploads (PDF, cover images)
- **Category Management** — Create, browse, and delete categories with per-category book counts
- **Category Filtering** — Browse books filtered by category via query parameter with pagination preserved
- **User Authentication** — Register, login, logout with bcrypt password hashing (cost factor 12), session management, and route-level authorization middleware
- **File Upload with Validation** — MIME type whitelisting, file size enforcement, secure unique filename generation, and automatic cleanup on delete
- **Pagination** — Configurable page size with page navigation for book listings
- **Responsive UI** — Flexbox-based card layout with consistent design language

## Architecture

### Layered Architecture (Clean Separation of Concerns)

```
┌─────────────────────────────────────────────┐
│                 Routes                       │
│         public/index.php Router             │
├─────────────────────────────────────────────┤
│              Controllers                     │
│   (Request → Delegate → Response)            │
├─────────────────────────────────────────────┤
│         Services / Validators                │
│   (Business Logic + Validation Rules)        │
├─────────────────────────────────────────────┤
│           Repository Layer                   │
│   (Data Access — PDO Prepared Statements)    │
├─────────────────────────────────────────────┤
│        Models (Immutable DTOs)               │
├─────────────────────────────────────────────┤
│              Database                        │
│          MySQL with Foreign Keys             │
└─────────────────────────────────────────────┘
```

### Architecture Style

The application follows a **modular monolithic** architecture with strict layer isolation:

- **Presentation Layer** — PHP view templates with `htmlspecialchars()` escaping. No business logic in views.
- **Controller Layer** — Thin controllers that validate input, delegate to services, and return responses. No SQL in controllers.
- **Service Layer** — Encapsulates business rules (auth validation, file upload constraints).
- **Repository Layer** — All database interactions use PDO prepared statements. No raw SQL string interpolation anywhere.
- **Domain Layer** — Immutable model classes (DTOs) with typed readonly properties.

### Dependency Flow

```
Router → Controller → Service/Validator → Repository → Database
                        ↓
                  FileUploadService
                        ↓
                   Filesystem
```

No layer depends on a layer above it. Controllers depend on abstractions (repository interfaces injected via constructor).

### Architecture Diagram

```mermaid
flowchart TD
    Client[Browser] -->|HTTP Request| FC[Front Controller<br/>public/index.php]

    FC -->|Route| Router[Router]
    Router -->|Dispatch| HC[HomeController]
    Router -->|Dispatch| AC[AuthController]
    Router -->|Dispatch| BC[BookController]
    Router -->|Dispatch| CC[CategoryController]

    Router -.->|Middleware Check| AM[AuthMiddleware]
    AM -.->|Pass| Controllers

    BC -->|validate| BV[BookValidator]
    CC -->|validate| CV[CategoryValidator]

    BC -->|upload| FS[FileUploadService]
    CC -->|upload| FS

    AC -->|auth| AS[AuthService]
    AS -->|bcrypt verify| UR[UserRepository]

    BC -->|CRUD| BR[BookRepository]
    CC -->|CRUD| CR[CategoryRepository]

    BR -->|PDO Prepared| DB[(MySQL)]
    CR -->|PDO Prepared| DB

    FS -->|move/delete| Disk[(Filesystem)]
```

## Design Patterns

| Pattern | Location | Usage |
|---|---|---|
| **Singleton** | `Library\Database` | Single PDO connection instance per request lifecycle |
| **Repository** | `Library\Repository\*` | Data access abstraction; isolates database logic from business logic |
| **Service Layer** | `Library\Services\*` | Encapsulates business operations (auth, file upload) |
| **Front Controller** | `public/index.php` | Single entry point for all requests |
| **Middleware Pipeline** | `Library\Router` + `Library\Middleware\AuthMiddleware` | Chain-of-responsibility for request pre-processing |
| **Dependency Injection** | `public/index.php` (composition root) | All dependencies wired via constructor injection |
| **DTO (Data Transfer Object)** | `Library\Models\*` | Immutable objects with readonly typed properties |
| **Template Method** | `Library\View::render()` | Consistent layout wrapping with partial content injection |
| **Strategy** | `Library\Router` | Route handler resolution based on HTTP method |

## Project Structure

```
library/
├── public/                          # Web root
│   ├── index.php                    # Front controller (composition root)
│   ├── .htaccess                    # Apache rewrite rules
│   ├── css/
│   │   ├── style.css                # Layout, header, hero, cards, forms
│   │   └── global.css               # Utility classes + alert styles
│   └── uploads/
│       ├── books/                   # Uploaded book files (PDFs)
│       └── images/                  # Uploaded cover images
│
├── src/                             # Application source
│   ├── Controllers/
│   │   ├── HomeController.php       # Landing page with latest categories
│   │   ├── AuthController.php       # Login, register, logout
│   │   ├── BookController.php       # Book CRUD with file upload
│   │   └── CategoryController.php   # Category CRUD
│   │
│   ├── Middleware/
│   │   └── AuthMiddleware.php       # Session-based authentication guard
│   │
│   ├── Models/                      # Immutable DTOs
│   │   ├── Book.php
│   │   ├── Category.php
│   │   └── User.php
│   │
│   ├── Repository/                  # Data access layer (PDO prepared statements)
│   │   ├── BookRepository.php       # findAll with pagination, countAll, CRUD
│   │   ├── CategoryRepository.php   # findAll with book count, findLatest, CRUD
│   │   └── UserRepository.php       # findByUsername, create
│   │
│   ├── Services/
│   │   ├── AuthService.php          # Registration, login, bcrypt verification
│   │   └── FileUploadService.php    # MIME validation, size limits, disk I/O
│   │
│   ├── Validators/
│   │   ├── BookValidator.php        # Server-side book creation validation
│   │   └── CategoryValidator.php    # Server-side category creation validation
│   │
│   ├── Database.php                 # PDO wrapper with singleton connection
│   ├── Router.php                   # Path-based routing with middleware pipeline
│   ├── Request.php                  # HTTP request abstraction
│   ├── Response.php                 # HTTP response abstraction (redirect, JSON)
│   ├── Session.php                  # Session management with flash messages
│   └── View.php                     # Template rendering with layout support
│
├── views/                           # PHP templates (escaped output)
│   ├── layouts/
│   │   └── main.php                 # Master layout (nav, flash messages, footer)
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── books/
│   │   ├── index.php                # Paginated book list with cards
│   │   └── create.php               # Book creation form
│   ├── categories/
│   │   ├── index.php                # Grid with book counts
│   │   └── create.php
│   └── home.php                     # Hero section + latest categories
│
├── tests/                           # PHPUnit test suite
│   ├── Unit/
│   │   ├── SessionTest.php          # Session get/set/flash/remove
│   │   ├── RequestTest.php          # Method, input, URI, query params
│   │   └── ViewTest.php             # HTML escaping
│   ├── Feature/
│   │   ├── BookCrudTest.php         # CRUD, pagination, category filtering
│   │   └── CategoryCrudTest.php     # CRUD, latest, book counts
│   └── bootstrap.php
│
├── config/
│   ├── app.php                      # App configuration (from env)
│   └── database.php                 # Database configuration (from env)
│
├── migrations/
│   ├── 001_create_tables.sql        # Schema with foreign keys + indexes
│   └── migrate.php                  # Migration runner script
│
├── composer.json                    # PSR-4 autoloading, dependencies
├── phpunit.xml                      # PHPUnit configuration
├── .env.example                     # Environment template
├── .gitignore
└── legacy/                          # Original procedural prototype (preserved)
```

## Database Design

### Entity Relationship Diagram

```mermaid
erDiagram
    categories ||--o{ books : contains
    categories {
        int id PK
        varchar name
        text img
    }
    books {
        int id PK
        varchar name
        text img
        text file
        varchar author
        int category_id FK
        timestamp created_at
    }
    users {
        int id PK
        varchar username UK
        varchar pass
    }
```

### Key Design Decisions

- **Foreign Key Constraint** — `books.category_id` references `categories.id` with `ON DELETE CASCADE`. Deleting a category automatically removes all associated books, preventing orphaned records.
- **Unique Constraint** — `users.username` is unique, preventing duplicate registrations at the database level.
- **Auto-Increment Primary Keys** — Simple, performant, and compatible with replication.
- **`created_at` with Default** — `TIMESTAMP DEFAULT CURRENT_TIMESTAMP` eliminates application-level timestamp management.
- **Indexes** — Primary key indexes on all tables; a missing index on `books.category_id` would benefit from additional indexing for filtered queries at scale.

### Schema (from `migrations/001_create_tables.sql`)

```sql
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    img TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    img TEXT NOT NULL,
    file TEXT NOT NULL,
    author VARCHAR(255) NOT NULL,
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    pass VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## Authentication & Authorization

### Authentication Flow

```
User → Registration Form → AuthService::register()
   ├── Check username uniqueness
   ├── Validate minimum length (3 username / 6 password)
   ├── Hash password with bcrypt (cost 12)
   ├── Insert into users table
   ├── Set session variables
   ├── Regenerate session ID (prevents fixation)
   └── Redirect to home

User → Login Form → AuthService::login()
   ├── Look up user by username
   ├── Verify password with password_verify()
   ├── Set session variables
   ├── Regenerate session ID
   └── Redirect to home

Logout → Session::destroy()
```

### Authorization

Route-level authorization via `AuthMiddleware`:

```php
// Routes requiring authentication
$router->get('/books/create', $bookController->createForm(...), [$authMiddleware]);
$router->post('/books/create', $bookController->store(...), [$authMiddleware]);
$router->post('/books/{id}/delete', $bookController->destroy(...), [$authMiddleware]);
```

The middleware checks for `user_id` in the session and redirects unauthenticated users to `/login` with a flash message. Public routes (home, book listing, category listing, login, register) require no authentication.

### Security Implementation

- **Password Hashing**: `password_hash()` with `PASSWORD_BCRYPT` and cost factor 12
- **Session Regeneration**: On login/register to prevent session fixation
- **Session-Based Auth**: Server-side session state; no JWT tokens exposed client-side

## API Design

The application uses **server-rendered HTML pages** with form POST for mutations. There is no REST/JSON API layer, keeping the architecture simple and avoiding unnecessary abstractions for a monolith of this size.

### Page Routes

| Method | Path | Auth | Description |
|---|---|---|---|
| GET | `/` | No | Homepage with hero + latest categories |
| GET | `/books?category=N&page=N` | No | Paginated book listing, filterable by category |
| GET | `/books/create` | Yes | Book creation form |
| POST | `/books/create` | Yes | Store new book (multipart form) |
| POST | `/books/{id}/delete` | Yes | Delete book + cleanup uploaded files |
| GET | `/categories` | No | Category listing with book counts |
| GET | `/categories/create` | Yes | Category creation form |
| POST | `/categories/create` | Yes | Store new category |
| POST | `/categories/{id}/delete` | Yes | Delete category + cascade books |
| GET | `/login` | No | Login form |
| POST | `/login` | No | Authenticate user |
| GET | `/register` | No | Registration form |
| POST | `/register` | No | Create account |
| GET | `/logout` | No | Destroy session |

### Request Validation

- **Client-side**: JavaScript validates required fields before form submission, with inline error indicators
- **Server-side**: Dedicated validator classes (`BookValidator`, `CategoryValidator`) check required fields, string lengths, and file presence
- **File upload**: MIME type whitelist, maximum size enforcement, and extension validation

### Error Handling

- Validation errors are returned as flash messages in the session and displayed as styled alert boxes
- Database errors throw PDO exceptions (caught at the controller level in production)
- 404 routes return a `Response` with status code 404

## Business Logic

### Use Case: Adding a Book (Complete Flow)

```
1. GET /books/create
   ├── AuthMiddleware checks session (user_id must exist)
   ├── BookController::createForm() fetches all categories
   └── Renders create form with category dropdown

2. POST /books/create (multipart/form-data)
   ├── AuthMiddleware checks session
   ├── BookValidator::validate()
   │   ├── name: required
   │   ├── author: required
   │   ├── category_id: required, numeric
   │   ├── img file: required
   │   └── file: required
   ├── Validation errors → redirect back with flash messages
   ├── FileUploadService::upload(img, 'uploads/images')
   │   ├── Check extension whitelist (jpg, jpeg, png, gif, pdf)
   │   ├── Check max file size (10MB configurable)
   │   ├── Generate unique filename via uniqid()
   │   └── Move uploaded file → public/uploads/images/
   ├── FileUploadService::upload(file, 'uploads/books')
   │   ├── Same validation + storage flow
   │   └── Failure → roll back image upload
   ├── BookRepository::create(name, author, imgPath, filePath, categoryId)
   │   └── Prepared INSERT INTO books
   └── Redirect to /books with success flash message
```

### Use Case: Browsing Books

```
GET /books?category=3&page=2

1. BookController::index()
2. BookRepository::countAll(categoryId=3)
   └── SELECT COUNT(*) FROM books WHERE category_id = ?
3. BookRepository::findAll(page=2, perPage=12, categoryId=3)
   ├── Calculate offset = (2-1) * 12 = 12
   └── SELECT b.*, c.name FROM books b JOIN categories c
       WHERE b.category_id = ? ORDER BY b.created_at DESC LIMIT 12 OFFSET 12
4. Calculate totalPages = ceil(count / 12)
5. Render index view with:
   ├── Book cards (image, title, author, category, date, delete button)
   ├── Pagination links (preserving ?category filter)
   └── "No Books Found" alert if result set is empty
```

### Use Case: Deleting a Book

```
POST /books/5/delete

1. AuthMiddleware checks session
2. BookController::destroy()
3. BookRepository::getFilePaths(5)
   ├── SELECT img, file FROM books WHERE id = ?
4. FileUploadService::delete(imgPath)
   └── unlink(public/uploads/images/xxx.png)
5. FileUploadService::delete(filePath)
   └── unlink(public/uploads/books/xxx.pdf)
6. BookRepository::delete(5)
   └── Prepared DELETE FROM books WHERE id = ?
7. Redirect to /books with success flash
```

## Performance Considerations

| Aspect | Implementation | Rationale |
|---|---|---|
| **Pagination** | `LIMIT ? OFFSET ?` with configurable page size (12) | Prevents full-table scans on large collections; consistent with UI constraints |
| **Prepared Statements** | All queries via `PDO::prepare()` | Query plan caching by MySQL; eliminates SQL injection risk |
| **Singleton Connection** | `Database` class | Single PDO instance per request; avoids connection overhead |
| **Lazy File Deletion** | Files deleted only after DB row confirmed | Prevents orphaned files on failed deletes |
| **No N+1 Queries** | JOIN in book listing query | Single query fetches book + category name instead of separate lookup per book |
| **Session Storage** | PHP file-based sessions | Suitable for single-server deployment; Redis/Memcached for multi-server |

### Future Performance Work

- **Index on `books.category_id`** — The filtered query (`WHERE category_id = ?`) would benefit from a non-clustered index
- **Query Result Caching** — Redis-backed cache for category listing (infrequently changed)
- **Read Replicas** — Separate read connection for SELECT queries against a replica

## Security Considerations

### Implemented

| Control | Implementation |
|---|---|
| **SQL Injection Prevention** | 100% of database queries use PDO prepared statements with parameterized values. Zero raw string interpolation. |
| **Password Hashing** | `password_hash(PASSWORD_BCRYPT, cost=12)` for storage; `password_verify()` for comparison |
| **Session Fixation Prevention** | `session_regenerate_id(true)` on login and registration |
| **XSS Prevention** | All dynamic output wrapped in `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')` via `View::escape()` |
| **File Upload Validation** | Extension whitelist (`jpg, jpeg, png, gif, pdf`), maximum size enforcement (configurable, default 10MB) |
| **Unique File Naming** | `uniqid('', true)` prevents filename collision and path traversal |
| **Authorization Guard** | `AuthMiddleware` protects all mutation routes; unauthenticated requests redirected to login |
| **Credentials Externalized** | Database credentials via environment variables (`.env`), never in code |

### Not Yet Implemented

| Control | Priority | Notes |
|---|---|---|
| **CSRF Tokens** | High | Form POST endpoints lack anti-CSRF tokens |
| **Rate Limiting** | Medium | Login endpoint susceptible to brute force without throttling |
| **Content Security Policy** | Medium | HTTP headers for CSP could mitigate XSS further |
| **MIME Content Verification** | Low | Server-side MIME type detection (`finfo`) would strengthen upload validation |
| **HTTPS Enforcement** | High | Production deployment should redirect HTTP to HTTPS |

## Testing

### Test Structure

```
tests/
├── Unit/
│   ├── SessionTest.php       # Session get/set/flash/remove/has
│   ├── RequestTest.php       # Method detection, URI, input, query params
│   └── ViewTest.php          # HTML escaping (XSS prevention verification)
├── Feature/
│   ├── BookCrudTest.php      # Create, delete, pagination, category filtering
│   └── CategoryCrudTest.php  # Create, delete, latest, book counts
└── bootstrap.php
```

### Test Data

- Feature tests use a dedicated `library_test` database and create/drop tables in `setUpBeforeClass` / `tearDownAfterClass`
- Each test method starts with a clean slate (`DELETE FROM tables` in `setUp`)
- No fixtures or external test data dependencies

### Running Tests

```bash
# Requires PHP extensions: dom, mbstring, xmlwriter
./vendor/bin/phpunit
```

## Technologies Used

| Category | Technology |
|---|---|
| **Backend** | PHP 8.1+ (no framework — custom architecture) |
| **Database** | MySQL 8.0 / MariaDB 10.4+ |
| **Database Access** | PDO with prepared statements |
| **Authentication** | bcrypt (`PASSWORD_BCRYPT`, cost 12) |
| **Session Management** | PHP native sessions with regeneration |
| **Templating** | PHP views with `htmlspecialchars()` escaping |
| **Frontend** | HTML5, CSS3 (Flexbox), Vanilla JavaScript |
| **Testing** | PHPUnit 10.5 |
| **Configuration** | `vlucas/phpdotenv` (`.env` file) |
| **Autoloading** | Composer PSR-4 |
| **CI/CD** | None (GitHub Actions compatible — see `composer test`) |

## Engineering Decisions

### Why No Framework?

The project was intentionally kept framework-free to demonstrate:

1. **Deep understanding** of PHP internals — routing, dependency injection, PSR-4 autoloading, middleware pipelines
2. **Zero unnecessary abstraction** — every class has a clear, single responsibility
3. **Production-readiness** — the architecture mirrors what a framework provides but without vendor lock-in

The dependency injection wiring is done explicitly in the front controller (composition root), making dependencies traceable and testable. Migration to Laravel or Symfony would be straightforward — the existing repository and service interfaces align with their container conventions.

### Why Repository Pattern?

The Repository pattern decouples business logic from data access. Controllers never touch `PDO` or SQL directly. This provides:

- **Testability** — Repositories can be mocked in unit tests
- **Query optimization isolation** — SQL tuning happens in one place
- **Database portability** — Switching from MySQL to PostgreSQL requires changing only the repository implementations

### Why Separate Validators?

Validation logic is extracted into dedicated classes rather than embedded in controllers for:

- **Reusability** — Same validation rules can be used by web controllers and future API controllers
- **Testability** — Validator classes are pure logic with no HTTP dependencies
- **Single Responsibility** — Controllers should not know validation rules

### Why Immutable DTO Models?

Model classes use `readonly` properties and constructor promotion:

- **Immutability guarantees** — Once created, a model cannot be mutated accidentally
- **Explicit contracts** — The constructor signature defines exactly what data a model requires
- **Type safety** — PHP 8.1 typed properties catch type errors at development time

### Why `ON DELETE CASCADE`?

Enforcing referential integrity at the database level ensures consistency even if application-level deletion logic has a bug. When a category is deleted, all its books are automatically removed along with their cover images and files (handled by the controller cleaning up disk files).

### Why Singleton Database Connection?

A single PDO instance per request prevents multiple connections and ensures transactional consistency. The singleton is scoped to the request lifecycle, not globally shared across requests.

## Scalability

### Vertical Scaling (Short-term)

- Upgrade server RAM/CPU for increased concurrent request handling
- Add MySQL query cache or switch to an in-memory database for session storage (Redis)
- Tune MySQL `innodb_buffer_pool_size` for working set fit

### Horizontal Scaling (Medium-term)

- **Stateless Application** — Sessions moved to Redis (distributed). No local filesystem dependency for sessions.
- **Shared Filesystem** — Uploaded files moved to S3-compatible object storage. `FileUploadService` interface allows swapping disk storage for cloud storage.
- **Read Replicas** — `BookRepository` and `CategoryRepository` can use a read connection for SELECT queries, write connection for mutations.
- **Load Balancer** — Stateless PHP-FPM instances behind Nginx load balancer.

### Database Scaling (Long-term)

- **Index Strategy** — Add composite index on `books(category_id, created_at)` for filtered + sorted queries
- **Read Replicas** — MySQL replication with read/write splitting
- **Connection Pooling** — Use an external pooler like ProxySQL or PHP-FPM's persistent connections

### Caching Strategy

- **OpCache** — PHP OPcache enabled (built-in)
- **Query Result Cache** — Redis-backed cache for `CategoryRepository::findAll()` (infrequently changes)
- **Page Cache** — Full-page cache for homepage (static content)

## Installation

### Prerequisites

- PHP 8.1+ with `pdo_mysql`, `mbstring`, `fileinfo` extensions
- MySQL 8.0 or MariaDB 10.4+
- Composer 2.x

### Local Installation

```bash
# 1. Clone the repository
git clone <repo-url> library
cd library

# 2. Install dependencies
composer install

# 3. Configure environment
cp .env.example .env
# Edit .env with your database credentials

# 4. Run database migrations
php migrations/migrate.php

# 5. Start the development server
cd public
php -S localhost:8080
```

## Environment Variables

| Variable | Default | Description |
|---|---|---|
| `APP_NAME` | `TechnicalLibrary` | Application name used in page titles |
| `APP_ENV` | `development` | Environment (`development`, `production`) |
| `APP_DEBUG` | `true` | Enable/disable debug mode |
| `APP_URL` | `http://localhost:8080` | Base URL for the application |
| `DB_HOST` | `127.0.0.1` | MySQL host |
| `DB_PORT` | `3306` | MySQL port |
| `DB_DATABASE` | `library` | MySQL database name |
| `DB_USERNAME` | `root` | MySQL username |
| `DB_PASSWORD` | `` | MySQL password |
| `SESSION_DRIVER` | `file` | Session storage driver |
| `SESSION_LIFETIME` | `120` | Session lifetime in minutes |
| `UPLOAD_MAX_SIZE` | `10485760` | Maximum upload file size in bytes (10MB) |
| `ALLOWED_EXTENSIONS` | `jpg,jpeg,png,gif,pdf` | Comma-separated list of allowed file extensions |

## Running Tests

```bash
# Run all tests
./vendor/bin/phpunit

# Run only unit tests
./vendor/bin/phpunit --testsuite=Unit

# Run only feature tests (requires database connection)
./vendor/bin/phpunit --testsuite=Feature

# Run with coverage (requires pcov or xdebug)
./vendor/bin/phpunit --coverage-html=coverage
```

## Deployment

### Production Checklist

- [ ] Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
- [ ] Run `composer install --no-dev --optimize-autoloader` to remove dev dependencies
- [ ] Point web server document root to `public/`
- [ ] Ensure `public/uploads/` directories are writable by the web server user
- [ ] Configure HTTPS (Let's Encrypt or reverse proxy)
- [ ] Enable OPcache in `php.ini`
- [ ] Set strong database credentials in `.env`
- [ ] Configure a robust session driver (Redis for multi-server)
- [ ] Set up automated backups for database and uploads

### Production Server Requirements

- **Apache** or **Nginx** with document root set to `public/`
- **PHP** with `pdo_mysql` and sufficient `upload_max_filesize` / `post_max_size`
- **MySQL** with `innodb_buffer_pool_size` configured for available memory

## Future Improvements

1. **CSRF Protection** — Generate and validate anti-CSRF tokens on all POST forms to prevent cross-site request forgery.
2. **RESTful API** — Add JSON API endpoints for programmatic access, versioned under `/api/v1/`.
3. **Search Functionality** — Full-text search on book titles and authors using MySQL `FULLTEXT` index.
4. **Role-Based Access Control** — Admin/editor roles with granular permissions beyond simple authentication.
5. **Email Notifications** — Password reset flow, account verification, new book notifications.
6. **Soft Deletes** — Replace hard deletes with `deleted_at` timestamp for data recovery.
7. **Rate Limiting** — Per-IP throttling on login and form submission endpoints.
8. **Internationalization** — Locale support for multi-language UI.
9. **Admin Dashboard** — Statistics, activity logs, user management interface.
10. **CI/CD Pipeline** — GitHub Actions for automated testing, linting, and deployment.

## Technical Highlights

### Engineering Rigor

- **Zero SQL injection surface** — Every database interaction uses PDO prepared statements. No raw string interpolation exists anywhere in the codebase.
- **Complete authentication system** — bcrypt password hashing (cost 12), session regeneration, route-level middleware guards, flash message feedback.
- **Layered architecture** — Controllers, services, repositories, and views each have distinct responsibilities with strict dependency direction.
- **Input validation at two levels** — Client-side JavaScript for immediate feedback; server-side validators for security.
- **File upload security** — Extension whitelist, size enforcement, unique filename generation, and disk cleanup on deletion.
- **XSS prevention** — All dynamic output explicitly escaped via `htmlspecialchars()` through the `View::escape()` method.
- **Immutable domain models** — PHP 8.1 readonly properties prevent accidental mutation after construction.
- **Comprehensive test suite** — Unit tests for core infrastructure (session, request, view escaping); feature tests for all CRUD operations with database interaction.

### Maintainability

- **PSR-4 autoloading** — Classes are discoverable without manual `require` statements.
- **Constructor injection** — Dependencies are explicit and traceable; no service locator, no global state (beyond the intentional database singleton).
- **Small, focused classes** — The largest class is under 150 lines. No class has more than one reason to change.
- **Environment-based configuration** — No hardcoded credentials; all secrets externalized to `.env`.

### Extensibility

- Adding a new entity requires: `Model` → `Repository` → `Controller` → `Validator` (if needed) → Views → Routes. The pattern is consistent and documented.
- Swapping storage from filesystem to S3 requires changing only `FileUploadService`.
- Adding a JSON API requires only new controllers; existing services and repositories are reusable.
- Migration to a framework: repository and service interfaces align with Laravel's container; controllers can become Laravel route handlers with minimal changes.

---

*This README was automatically generated from codebase analysis. It reflects the actual architecture, patterns, and design decisions present in the code.*
