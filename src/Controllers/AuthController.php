<?php

namespace Library\Controllers;

use Library\Request;
use Library\Response;
use Library\Services\AuthService;
use Library\Session;
use Library\View;

class AuthController
{
    public function __construct(
        private AuthService $auth,
        private View $view,
    ) {}

    public function loginForm(Request $request, Session $session, array $params, callable $next): Response
    {
        if ($this->auth->isAuthenticated()) {
            return Response::redirect('/');
        }

        $html = $this->view->render('auth/login');
        return new Response($html);
    }

    public function login(Request $request, Session $session, array $params, callable $next): Response
    {
        $username = $request->input('username', '');
        $password = $request->input('password', '');

        $result = $this->auth->login($username, $password);

        if (!$result['success']) {
            return Response::redirect('/login')
                ->withFlash($session, 'error', $result['error']);
        }

        return Response::redirect('/');
    }

    public function registerForm(Request $request, Session $session, array $params, callable $next): Response
    {
        if ($this->auth->isAuthenticated()) {
            return Response::redirect('/');
        }

        $html = $this->view->render('auth/register');
        return new Response($html);
    }

    public function register(Request $request, Session $session, array $params, callable $next): Response
    {
        $username = $request->input('username', '');
        $password = $request->input('password', '');

        $result = $this->auth->register($username, $password);

        if (!$result['success']) {
            return Response::redirect('/register')
                ->withFlash($session, 'error', $result['error']);
        }

        return Response::redirect('/');
    }

    public function logout(Request $request, Session $session, array $params, callable $next): Response
    {
        $this->auth->logout();
        return Response::redirect('/');
    }
}
