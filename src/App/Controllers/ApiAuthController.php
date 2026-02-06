<?php

declare(strict_types=1);

namespace App\Controllers;

use Walu\Core\Auth\AuthManager;
use Walu\Core\Controller;
use Walu\Core\Database;
use Walu\Core\Request;
use Walu\Core\Response;
use Walu\Core\View;

final class ApiAuthController extends Controller
{
    public function __construct(
        Request $request,
        View $view,
        private AuthManager $auth,
        private Database $database
    ) {
        parent::__construct($request, $view);
    }

    public function token(): Response
    {
        $email = (string) $this->request->input('email', '');
        $password = (string) $this->request->input('password', '');
        $name = (string) $this->request->input('name', 'api-token');

        if ($email === '' || $password === '') {
            return Response::json(['message' => 'Email and password are required.'], 422);
        }

        if (! $this->auth->attempt($email, $password)) {
            return Response::json(['message' => 'Invalid credentials.'], 401);
        }

        $userId = $this->auth->id();
        $token = $this->auth->createToken((int) $userId, $name, ['*']);

        return Response::json([
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function me(): Response
    {
        $user = $this->auth->user();
        return Response::json(['user' => $user]);
    }

    public function logout(): Response
    {
        return Response::json(['message' => 'Logged out.']);
    }
}
