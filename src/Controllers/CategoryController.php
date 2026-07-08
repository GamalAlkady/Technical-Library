<?php

namespace Library\Controllers;

use Library\Repository\CategoryRepository;
use Library\Request;
use Library\Response;
use Library\Services\FileUploadService;
use Library\Session;
use Library\Validators\CategoryValidator;
use Library\View;

class CategoryController
{
    public function __construct(
        private CategoryRepository $categories,
        private FileUploadService $uploader,
        private CategoryValidator $validator,
        private View $view,
    ) {}

    public function index(Request $request, Session $session, array $params, callable $next): Response
    {
        $categoryList = $this->categories->findAll();

        $html = $this->view->render('categories/index', [
            'categories' => $categoryList,
        ]);

        return new Response($html);
    }

    public function createForm(Request $request, Session $session, array $params, callable $next): Response
    {
        $html = $this->view->render('categories/create');
        return new Response($html);
    }

    public function store(Request $request, Session $session, array $params, callable $next): Response
    {
        $errors = $this->validator->validate($request);

        if (!empty($errors)) {
            return Response::redirect('/categories/create')
                ->withFlash($session, 'errors', $errors);
        }

        $imgResult = $this->uploader->upload($request->file('img'), 'uploads/images');
        if (!$imgResult['success']) {
            return Response::redirect('/categories/create')
                ->withFlash($session, 'error', $imgResult['error']);
        }

        $this->categories->create(
            $request->input('name'),
            $imgResult['path'],
        );

        return Response::redirect('/categories')
            ->withFlash($session, 'success', 'Category added successfully.');
    }

    public function destroy(Request $request, Session $session, array $params, callable $next): Response
    {
        $id = (int) ($params['id'] ?? 0);

        $imgPath = $this->categories->getImagePath($id);
        if ($imgPath) {
            $this->uploader->delete($imgPath);
        }

        $this->categories->delete($id);

        return Response::redirect('/categories')
            ->withFlash($session, 'success', 'Category deleted successfully.');
    }
}
