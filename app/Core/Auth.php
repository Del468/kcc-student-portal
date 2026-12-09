<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\Admin;
use App\Models\Student;

/** Keeps track of who is signed in. All database lookups go through the models. */
final class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Returns 'ok', 'pending', 'declined' or 'invalid'.
     * Approval status is only revealed after the correct password is given.
     */
    public static function attempt(string $email, string $password): string
    {
        $admin = Admin::findByEmail($email);
        if ($admin && password_verify($password, $admin['password_hash'])) {
            self::start((int)$admin['id'], $admin['email'], 'admin');
            return 'ok';
        }

        $student = Student::findByEmail($email);
        if ($student && password_verify($password, $student['password_hash'])) {
            if ($student['approval_status'] !== 'approved') {
                return $student['approval_status'];
            }
            self::start((int)$student['id'], $student['email'], 'student');
            return 'ok';
        }

        return 'invalid';
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    private static function start(int $id, string $email, string $role): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $id, 'email' => $email, 'role' => $role];
    }
}
