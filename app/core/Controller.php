<?php

class Controller
{
    public function view($view, $data = [], $layout = true)
    {
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            $this->abort(500, 'View nao encontrada.');
        }

        extract($data, EXTR_SKIP);

        if ($layout) {
            require __DIR__ . '/../views/layouts/main.php';
            return;
        }

        require $viewFile;
    }

    protected function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            if (empty($_SESSION['csrf_token'])) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }
            return;
        }

        $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_httponly', '1');

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    public function csrfToken(): string
    {
        $this->startSession();
        return $_SESSION['csrf_token'];
    }

    public function csrfField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e($this->csrfToken()) . '">';
    }

    protected function validateCsrf(): void
    {
        $this->startSession();
        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token) || $token === '' || !hash_equals($_SESSION['csrf_token'], $token)) {
            $this->abort(403, 'Token CSRF invalido.');
        }
    }

    protected function requirePost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->abort(405, 'Metodo nao permitido.');
        }
    }

    protected function requireAuth(): int
    {
        $this->startSession();
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        return (int) $_SESSION['user_id'];
    }

    protected function redirect(string $path): void
    {
        if (preg_match('#^https?://#i', $path)) {
            header('Location: ' . $path);
            exit;
        }

        header('Location: ' . url($path));
        exit;
    }

    protected function abort(int $statusCode, string $message = 'Erro interno.'): void
    {
        http_response_code($statusCode);
        echo '<h1>' . e($message) . '</h1>';
        exit;
    }
}
