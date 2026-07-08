<?php

namespace Library\Validators;

use Library\Request;

class CategoryValidator
{
    public function validate(Request $request): array
    {
        $errors = [];

        $name = $request->input('name');

        if (empty($name)) {
            $errors['name'] = 'Category name is required.';
        } elseif (strlen($name) > 255) {
            $errors['name'] = 'Category name must not exceed 255 characters.';
        }

        if (!$request->hasFile('img')) {
            $errors['img'] = 'Category image is required.';
        }

        return $errors;
    }
}
