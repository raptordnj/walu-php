<?php

declare(strict_types=1);

namespace App\Controllers;

use Walu\Core\Auth\AuthManager;
use Walu\Core\Controller;
use Walu\Core\Database;
use Walu\Core\Request;
use Walu\Core\Response;
use Walu\Core\View;

final class AuthController extends Controller
{
    public function __construct(
        Request $request,
        View $view,
        private AuthManager $auth,
        private Database $database
    ) {
        parent::__construct($request, $view);
    }

    public function showLogin(): Response
    {
        return $this->render('auth/login', [
            'title' => 'Login',
            'errors' => [],
            'old' => [],
        ]);
    }

    public function login(): Response
    {
        $email = (string) $this->request->post('email', '');
        $password = (string) $this->request->post('password', '');

        if ($email === '' || $password === '') {
            return $this->render('auth/login', [
                'title' => 'Login',
                'errors' => ['email' => ['Email and password are required.']],
                'old' => ['email' => $email],
            ], 422);
        }

        if (! $this->auth->attempt($email, $password)) {
            return $this->render('auth/login', [
                'title' => 'Login',
                'errors' => ['email' => ['These credentials do not match our records.']],
                'old' => ['email' => $email],
            ], 422);
        }

        return $this->redirect('/');
    }

    public function showRegister(): Response
    {
        return $this->render('auth/register', [
            'title' => 'Register',
            'errors' => [],
            'old' => [],
        ]);
    }

    public function register(): Response
    {
        $name = (string) $this->request->post('name', '');
        $email = (string) $this->request->post('email', '');
        $password = (string) $this->request->post('password', '');

        $errors = [];
        if ($name === '') {
            $errors['name'][] = 'Name is required.';
        }
        if ($email === '') {
            $errors['email'][] = 'Email is required.';
        }
        if ($password === '') {
            $errors['password'][] = 'Password is required.';
        }

        if ($errors !== []) {
            return $this->render('auth/register', [
                'title' => 'Register',
                'errors' => $errors,
                'old' => ['name' => $name, 'email' => $email],
            ], 422);
        }

        $stmt = $this->database->pdo()->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            return $this->render('auth/register', [
                'title' => 'Register',
                'errors' => ['email' => ['Email already taken.']],
                'old' => ['name' => $name, 'email' => $email],
            ], 422);
        }

        $hash = password_hash($password, $this->passwordAlgo(), $this->passwordOptions());
        $stmt = $this->database->pdo()->prepare(
            'INSERT INTO users (name, email, password, created_at, updated_at) VALUES (:name, :email, :password, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hash,
        ]);

        $id = (int) $this->database->pdo()->lastInsertId();
        $this->auth->loginId($id);

        return $this->redirect('/');
    }

    public function logout(): Response
    {
        $this->auth->logout();
        return $this->redirect('/');
    }

    private function passwordAlgo(): string|int
    {
        return config('auth.passwords.algo', PASSWORD_BCRYPT);
    }

    private function passwordOptions(): array
    {
        return (array) config('auth.passwords.options', []);
    }
}
