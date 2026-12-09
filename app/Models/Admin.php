<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Admin model: queries on the admins table. */
final class Admin
{
    public static function exists(): bool
    {
        return (int)Database::connection()->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM admins WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public static function create(string $email, string $password): int
    {
        $db = Database::connection();
        $stmt = $db->prepare('INSERT INTO admins (email, password_hash) VALUES (?, ?)');
        $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
        return (int)$db->lastInsertId();
    }
}
