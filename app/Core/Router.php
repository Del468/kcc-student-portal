<?php
declare(strict_types=1);

namespace App\Core;

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\StudentsController;

/**
 * Reads the URL and calls the matching controller method.
 * Each route: [HTTP methods, controller, method, needs a numeric id?]
 */
final class Router
{
    private const ROUTES = [
        'login'            => ['GET|POST', AuthController::class, 'login', false],
        'register'         => ['GET|POST', AuthController::class, 'register', false],
        'setup-admin'      => ['GET|POST', AuthController::class, 'setupAdmin', false],
        'logout'           => ['POST', AuthController::class, 'logout', false],
        'admin'            => ['GET', AdminController::class, 'index', false],
        'admin/approve'    => ['POST', AdminController::class, 'approve', true],
        'admin/decline'    => ['POST', AdminController::class, 'decline', true],
        'students'         => ['GET', StudentsController::class, 'index', false],
        'students/create'  => ['GET|POST', StudentsController::class, 'create', false],
        'students/edit'    => ['GET|POST', StudentsController::class, 'edit', true],
        'students/delete'  => ['POST', StudentsController::class, 'delete', true],
    ];

    public function dispatch(): void
    {
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $basePath = Controller::basePath();
        if ($basePath !== '' && str_starts_with($requestPath, $basePath)) {
            $requestPath = substr($requestPath, strlen($basePath));
        }
        $path = trim($requestPath, '/');
        if ($path === '' || $path === 'index.php') {
            $path = 'students';
        }

        // Split "students/edit/5" into the route "students/edit" and the id "5".
        $id = null;
        if (preg_match('#^(.+)/(\d+)$#', $path, $m)) {
            [$path, $id] = [$m[1], (int)$m[2]];
        }

        $route = self::ROUTES[$path] ?? null;
        if ($route === null || $route[3] !== ($id !== null) || ($id !== null && $id < 1)) {
            Controller::abort(404, 'Page not found', 'That page or student record could not be found.');
        }
        if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', explode('|', $route[0]), true)) {
            Controller::abort(405, 'Action not allowed', 'This page cannot be opened that way. Use the buttons in the app.');
        }

        [, $class, $method] = $route;
        $id === null ? (new $class())->$method() : (new $class())->$method($id);
    }
}
