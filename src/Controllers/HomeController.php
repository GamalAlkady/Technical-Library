<?php

namespace Library\Controllers;

use Library\Repository\CategoryRepository;
use Library\Request;
use Library\Response;
use Library\Session;
use Library\View;

class HomeController
{
    public function __construct(
        private CategoryRepository $categories,
        private View $view,
    ) {}

    public function __invoke(Request $request, Session $session, array $params, callable $next): Response
    {
        $latestCategories = $this->categories->findLatest(3);

        $html = $this->view->render('home', [
            'latestCategories' => $latestCategories,
        ]);

        return new Response($html);
    }
}
