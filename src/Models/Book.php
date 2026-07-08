<?php

namespace Library\Models;

class Book
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly string $name = '',
        public readonly string $author = '',
        public readonly string $img = '',
        public readonly string $file = '',
        public readonly int $categoryId = 0,
        public readonly ?string $createdAt = null,
        public readonly ?string $categoryName = null,
    ) {}
}
