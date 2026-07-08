<?php

namespace Library\Validators;

use Library\Request;

class BookValidator
{
    public function validate(Request $request): array
    {
        $errors = [];

        $name = $request->input('name');
        $author = $request->input('author');
        $categoryId = $request->input('category_id');

        if (empty($name)) {
            $errors['name'] = 'Book name is required.';
        }

        if (empty($author)) {
            $errors['author'] = 'Author is required.';
        }

        if (empty($categoryId) || !is_numeric($categoryId)) {
            $errors['category_id'] = 'Please select a category.';
        }

        if (!$request->hasFile('img')) {
            $errors['img'] = 'Book image is required.';
        }

        if (!$request->hasFile('file')) {
            $errors['file'] = 'Book file is required.';
        }

        return $errors;
    }
}
