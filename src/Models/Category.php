<?php

namespace Library\Models;

class Category
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly string $name = '',
        public readonly string $img = '',
        public readonly int $numberBooks = 0,
    ) {}
}
