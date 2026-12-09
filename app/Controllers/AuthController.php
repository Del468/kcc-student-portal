<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Admin;
use App\Models\Student;

final class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::user()) {
            $this->redirect(Auth::user()['role'] === 'admin' ? '/admin' : '/students');
        }
        $error = null;
        $email = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $email = trim((string)($_POST['email'] ?? ''));
            $result = Auth::attempt($email, (string)($_POST['password'] ?? ''));
            if ($result === 'ok') {
                $this->redirect(Auth::user()['role'] === 'admin' ? '/admin' : '/students');
            }
            $error = match ($result) {
                'pending' => 'Your registration is still waiting for administrator approval.',
                'declined' => 'Your registration was declined. Please contact the registrar\'s office.',
                default => 'The email or password is incorrect.',
            };
        }
        $this->render('auth/login', [
            'title' => 'Sign in',
            'error' => $error,
            'email' => $email,
            'adminExists' => Admin::exists(),
        ]);
    }

    public function setupAdmin(): void
    {
        if (Admin::exists()) {
            self::abort(404, 'Page not found', 'Administrator setup has already been completed.');
        }
        $errors = [];
        $email = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Enter a valid email address.';
            }
            if (mb_strlen($password) < Student::MIN_PASSWORD) {
                $errors['password'] = 'Use at least ' . Student::MIN_PASSWORD . ' characters.';
            } elseif ($password !== ($_POST['confirm_password'] ?? '')) {
                $errors['confirm_password'] = 'The two passwords do not match.';
            }
            if (!$errors) {
                Admin::create($email, $password);
                $this->flash('Administrator account created. You can sign in now.');
                $this->redirect('/login');
            }
        }
        $this->render('auth/setup', ['title' => 'Administrator setup', 'errors' => $errors, 'email' => $email]);
    }

    public function register(): void
    {
        $errors = [];
        $student = Student::clean([], true);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $student = Student::clean($_POST, true);
            $errors = Student::validate($student, true);
            if (!$errors) {
                Student::create($student, 'pending');
                $this->render('auth/pending', ['title' => 'Registration submitted']);
                return;
            }
        }
        // Passwords are never sent back to the browser.
        $student['password'] = $student['confirm_password'] = '';
        $this->render('auth/register', ['title' => 'Student registration', 'student' => $student, 'errors' => $errors]);
    }

    public function logout(): void
    {
        $this->verifyCsrf();
        Auth::logout();
        $this->flash('You have been signed out.');
        $this->redirect('/login');
    }
}
