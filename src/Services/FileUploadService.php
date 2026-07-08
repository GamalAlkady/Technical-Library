<?php

namespace Library\Services;

class FileUploadService
{
    private int $maxSize;
    private array $allowedExtensions;

    public function __construct(int $maxSize, array $allowedExtensions)
    {
        $this->maxSize = $maxSize;
        $this->allowedExtensions = $allowedExtensions;
    }

    public function upload(array $file, string $baseFolder): array
    {
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $this->allowedExtensions, true)) {
            return [
                'success' => false,
                'error' => "File type '{$extension}' is not allowed. Allowed: " . implode(', ', $this->allowedExtensions),
            ];
        }

        if ($file['size'] > $this->maxSize) {
            $maxMb = $this->maxSize / 1048576;
            return [
                'success' => false,
                'error' => "File exceeds maximum size of {$maxMb}MB.",
            ];
        }

        $filename = $baseFolder . '/' . uniqid('', true) . '.' . $extension;
        $publicDir = dirname(__DIR__, 2) . '/public';

        $destDir = dirname($publicDir . '/' . $filename);
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $publicDir . '/' . $filename)) {
            return ['success' => false, 'error' => 'Failed to move uploaded file.'];
        }

        return ['success' => true, 'path' => $filename];
    }

    public function delete(string $path): bool
    {
        $fullPath = dirname(__DIR__, 2) . '/public/' . $path;
        if (!empty($path) && file_exists($fullPath)) {
            return unlink($fullPath);
        }
        return false;
    }
}
