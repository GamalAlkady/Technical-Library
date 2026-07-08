<?php

namespace Library\Models;

class User
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly string $username = '',
        public readonly string $password = '',
    ) {}
}
