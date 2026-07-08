<?php

return [
    'name' => $_ENV['APP_NAME'] ?? 'TechnicalLibrary',
    'env' => $_ENV['APP_ENV'] ?? 'production',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
    'url' => $_ENV['APP_URL'] ?? 'http://localhost:8080',
    'upload_max_size' => (int) ($_ENV['UPLOAD_MAX_SIZE'] ?? 10485760),
    'allowed_extensions' => explode(',', $_ENV['ALLOWED_EXTENSIONS'] ?? 'jpg,jpeg,png,gif,pdf'),
];
