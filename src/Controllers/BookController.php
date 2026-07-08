<?php

namespace Library\Controllers;

use Library\Repository\BookRepository;
use Library\Repository\CategoryRepository;
use Library\Request;
use Library\Response;
use Library\Services\FileUploadService;
use Library\Session;
use Library\Validators\BookValidator;
use Library\View;

class BookController
{
    public function __construct(
        private BookRepository $books,
        private CategoryRepository $categories,
        private FileUploadService $uploader,
        private BookValidator $validator,
        private View $view,
    ) {}

    public function index(Request $request, Session $session, array $params, callable $next): Response
    {
        $categoryId = $request->query('category');
        $page = max(1, (int) $request->query('page', '1'));

        $bookList = $this->books->findAll($page, 12, $categoryId ? (int) $categoryId : null);
        $total = $this->books->countAll($categoryId ? (int) $categoryId : null);
        $totalPages = max(1, (int) ceil($total / 12));

        $html = $this->view->render('books/index', [
            'books' => $bookList,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'categoryId' => $categoryId,
        ]);

        return new Response($html);
    }

    public function createForm(Request $request, Session $session, array $params, callable $next): Response
    {
        $categories = $this->categories->findAll();

        $html = $this->view->render('books/create', [
            'categories' => $categories,
        ]);

        return new Response($html);
    }

    public function store(Request $request, Session $session, array $params, callable $next): Response
    {
        $errors = $this->validator->validate($request);

        if (!empty($errors)) {
            return Response::redirect('/books/create')
                ->withFlash($session, 'errors', $errors);
        }

        $imgResult = $this->uploader->upload($request->file('img'), 'uploads/images');
        if (!$imgResult['success']) {
            return Response::redirect('/books/create')
                ->withFlash($session, 'error', $imgResult['error']);
        }

        $fileResult = $this->uploader->upload($request->file('file'), 'uploads/books');
        if (!$fileResult['success']) {
            $this->uploader->delete($imgResult['path']);
            return Response::redirect('/books/create')
                ->withFlash($session, 'error', $fileResult['error']);
        }

        $this->books->create(
            $request->input('name'),
            $request->input('author'),
            $imgResult['path'],
            $fileResult['path'],
            (int) $request->input('category_id'),
        );

        return Response::redirect('/books')
            ->withFlash($session, 'success', 'Book added successfully.');
    }

    public function destroy(Request $request, Session $session, array $params, callable $next): Response
    {
        $id = (int) ($params['id'] ?? 0);

        $paths = $this->books->getFilePaths($id);

        if ($paths) {
            $this->uploader->delete($paths['img']);
            $this->uploader->delete($paths['file']);
        }

        $this->books->delete($id);

        return Response::redirect('/books')
            ->withFlash($session, 'success', 'Book deleted successfully.');
    }
}
