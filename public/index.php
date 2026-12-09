<?php
declare(strict_types=1);

// Front controller: every request comes through this file (see .htaccess).

date_default_timezone_set('Asia/Manila');

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

// Buffer output so an error page can replace a half-rendered page.
ob_start();

$app = dirname(__DIR__) . '/app';
require $app . '/Core/Database.php';
require $app . '/Core/Controller.php';
require $app . '/Core/Auth.php';
require $app . '/Core/Router.php';
require $app . '/Models/Admin.php';
require $app . '/Models/Student.php';
require $app . '/Controllers/AuthController.php';
require $app . '/Controllers/AdminController.php';
require $app . '/Controllers/StudentsController.php';

use App\Core\Controller;
use App\Core\Router;

try {
    (new Router())->dispatch();
} catch (PDOException $e) {
    error_log($e->getMessage());
    Controller::abort(500, 'We couldn\'t reach the database', 'Check that MySQL is running in XAMPP and that the database was imported, then refresh this page.');
} catch (Throwable $e) {
    error_log($e->getMessage());
    Controller::abort(500, 'Something went wrong', 'The page could not be loaded. Please try again.');
}
