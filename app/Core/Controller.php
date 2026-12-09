<?php
declare(strict_types=1);

namespace App\Core;

class Controller
{
    public static function basePath(): string
    {
        return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
    }

    /** Shows a full-page error (404, 403, 419, 500) and stops. Used by controllers, the router and index.php. */
    public static function abort(int $status, string $title, string $message): never
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        http_response_code($status);
        $basePath = self::basePath();
        require dirname(__DIR__) . '/Views/errors/error.php';
        exit;
    }

    protected function render(string $view, array $data = []): void
    {
        $viewFile = dirname(__DIR__) . '/Views/' . $view . '.php';
        if (!is_file($viewFile)) {
            self::abort(500, 'Something went wrong', 'The page template is missing.');
        }
        $data += ['title' => 'Student records', 'errors' => []];
        $data['token'] = $this->csrfToken();
        $data['currentUser'] = Auth::user();
        $data['basePath'] = self::basePath();
        extract($data, EXTR_SKIP);
        require dirname(__DIR__) . '/Views/layout/header.php';
        require $viewFile;
        require dirname(__DIR__) . '/Views/layout/footer.php';
    }

    protected function redirect(string $path = '/students'): never
    {
        header('Location: ' . self::basePath() . $path);
        exit;
    }

    protected function flash(string $message): void
    {
        $_SESSION['flash'] = $message;
    }

    protected function csrfToken(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    protected function verifyCsrf(): void
    {
        if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['_token'] ?? ''))) {
            self::abort(419, 'This form expired', 'Go back, refresh the page, and try again.');
        }
    }

    /** Sends guests to the login page; a signed-in user with the wrong role gets a 403 page. */
    protected function requireLogin(?string $role = null): array
    {
        $user = Auth::user();
        if (!$user) {
            $this->redirect('/login');
        }
        if ($role !== null && $user['role'] !== $role) {
            self::abort(403, 'Not allowed', 'Your account does not have access to this page.');
        }
        return $user;
    }
}
