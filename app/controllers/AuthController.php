<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller
{
    public function login()
    {
        $this->startSession();

        if (!empty($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }

        $this->view('auth/login', [], false);
    }

    public function authenticate()
    {
        $this->requirePost();
        $this->validateCsrf();

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && isset($user['password']) && password_verify($password, $user['password'])) {
            $this->startSession();
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $this->redirect('/dashboard');
        }

        $this->redirect('/login');
    }

    public function logout()
    {
        $this->requirePost();
        $this->validateCsrf();
        $this->startSession();

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', (bool) $params['secure'], (bool) $params['httponly']);
        }

        session_destroy();
        $this->redirect('/login');
    }
}

