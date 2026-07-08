<?php

namespace Library\Middleware;

use Library\Request;
use Library\Response;
use Library\Session;

class AuthMiddleware
{
    public function __invoke(Request $request, Session $session, array $params, callable $next): Response
    {
        if (!$session->has('user_id')) {
            return Response::redirect('/login')->withFlash($session, 'error', 'Please login to continue.');
        }

        return $next($request, $session, $params);
    }
}
