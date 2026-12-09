<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use DateTimeImmutable;

/**
 * Student model: every query on the students table, plus the rules a
 * student record must follow (validation).
 */
final class Student
{
    public const LEVEL_GRADES = [
        'High School' => [7, 8, 9, 10],
        'Senior High' => [11, 12],
        'College' => [1, 2, 3, 4],
    ];

    public const SECTIONS = ['A', 'B', 'C', 'D', 'E', 'F'];

    public const COURSES = [
        'BEEd', 'BECEd', 'BSEd English', 'BSEd Filipino', 'BSEd Mathematics', 'BSEd Science',
        'BSEd Values Education', 'BPEd', 'AB Philosophy', 'BS Psychology', 'BS Accountancy',
        'BS Management Accounting', 'BSBA Financial Management', 'BSBA Marketing Management',
        'BS Information Technology', 'BS Tourism Management', 'BS Criminology',
    ];

    public const MIN_PASSWORD = 12;

    private const PROFILE_FIELDS = [
        'first_name', 'middle_name', 'last_name', 'suffix', 'sex', 'birth_day',
        'school_level', 'grade_level', 'course', 'section',
    ];

    // ---------- Read ----------

    public static function all(): array
    {
        return Database::connection()->query('SELECT * FROM students ORDER BY id DESC')->fetchAll();
    }

    public static function approved(): array
    {
        return Database::connection()
            ->query("SELECT * FROM students WHERE approval_status = 'approved' ORDER BY id DESC")
            ->fetchAll();
    }

    public static function pending(string $search = ''): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT * FROM students
             WHERE approval_status = 'pending'
               AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)
             ORDER BY id DESC"
        );
        $like = '%' . $search . '%';
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll();
    }

    public static function countPending(): int
    {
        return (int)Database::connection()
            ->query("SELECT COUNT(*) FROM students WHERE approval_status = 'pending'")
            ->fetchColumn();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM students WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM students WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    // ---------- Create / Update / Delete ----------

    /** Creates a student account. Admin-created accounts are approved; self-registered ones wait as pending. */
    public static function create(array $data, string $status = 'approved'): int
    {
        $db = Database::connection();
        $stmt = $db->prepare(
            'INSERT INTO students
                (email, password_hash, first_name, middle_name, last_name, suffix, sex, birth_day,
                 school_level, grade_level, course, section, approval_status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['first_name'],
            $data['middle_name'],
            $data['last_name'],
            $data['suffix'],
            $data['sex'],
            $data['birth_day'],
            $data['school_level'],
            (int)$data['grade_level'],
            $data['course'],
            $data['section'],
            $status,
        ]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE students
             SET first_name = ?, middle_name = ?, last_name = ?, suffix = ?, sex = ?, birth_day = ?,
                 school_level = ?, grade_level = ?, course = ?, section = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['first_name'], $data['middle_name'], $data['last_name'], $data['suffix'],
            $data['sex'], $data['birth_day'], $data['school_level'], (int)$data['grade_level'],
            $data['course'], $data['section'], $id,
        ]);
    }

    /** Approves or declines a registration that is still pending. */
    public static function setStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['approved', 'declined'], true)) {
            return false;
        }
        $stmt = Database::connection()->prepare(
            "UPDATE students SET approval_status = ? WHERE id = ? AND approval_status = 'pending'"
        );
        $stmt->execute([$status, $id]);
        return $stmt->rowCount() > 0;
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::connection()->prepare('DELETE FROM students WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    // ---------- Validation ----------

    /**
     * Keeps only known form fields, trims them, and turns empty optional fields into NULL.
     * $withAccount adds email/password fields (used for registration and admin "Add student").
     */
    public static function clean(array $input, bool $withAccount = false): array
    {
        $fields = $withAccount
            ? array_merge(['email', 'password', 'confirm_password'], self::PROFILE_FIELDS)
            : self::PROFILE_FIELDS;
        $data = [];
        foreach ($fields as $field) {
            $value = $input[$field] ?? '';
            $value = is_string($value) ? $value : '';
            $data[$field] = in_array($field, ['password', 'confirm_password'], true) ? $value : trim($value);
        }
        foreach (['middle_name', 'suffix', 'course'] as $optional) {
            $data[$optional] = $data[$optional] === '' ? null : $data[$optional];
        }
        if ($data['school_level'] !== 'College') {
            $data['course'] = null;
        }
        return $data;
    }

    /** Returns errors keyed by field name, so each message can be shown under its own input. */
    public static function validate(array $data, bool $withAccount = false): array
    {
        $errors = [];

        if ($withAccount) {
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 190) {
                $errors['email'] = 'Enter a valid email address, like name@example.com.';
            } elseif (self::findByEmail($data['email']) || Admin::findByEmail($data['email'])) {
                $errors['email'] = 'That email is already registered.';
            }
            if (mb_strlen($data['password']) < self::MIN_PASSWORD) {
                $errors['password'] = 'Use at least ' . self::MIN_PASSWORD . ' characters.';
            } elseif ($data['password'] !== $data['confirm_password']) {
                $errors['confirm_password'] = 'The two passwords do not match.';
            }
        }

        $labels = ['first_name' => 'First name', 'middle_name' => 'Middle name', 'last_name' => 'Last name', 'suffix' => 'Suffix'];
        $limits = ['first_name' => 100, 'middle_name' => 100, 'last_name' => 100, 'suffix' => 20];
        foreach ($limits as $field => $limit) {
            $value = $data[$field] ?? null;
            if (in_array($field, ['first_name', 'last_name'], true) && ($value === null || $value === '')) {
                $errors[$field] = $labels[$field] . ' is required.';
            } elseif ($value !== null && mb_strlen($value) > $limit) {
                $errors[$field] = $labels[$field] . " must be {$limit} characters or fewer.";
            } elseif ($value !== null && $value !== '' && !preg_match("/^[\p{L}\p{M} .'\-]+$/u", $value)) {
                $errors[$field] = $labels[$field] . ' can only contain letters, spaces, periods, hyphens and apostrophes.';
            }
        }

        if (!in_array($data['sex'], ['Male', 'Female'], true)) {
            $errors['sex'] = 'Choose Male or Female.';
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $data['birth_day']);
        if (!$date || $date->format('Y-m-d') !== $data['birth_day']) {
            $errors['birth_day'] = 'Enter a valid birth date.';
        } elseif ($date > new DateTimeImmutable('today')) {
            $errors['birth_day'] = 'Birth date cannot be in the future.';
        } elseif ($date < new DateTimeImmutable('-100 years')) {
            $errors['birth_day'] = 'Check the birth year; it is more than 100 years ago.';
        }

        $level = $data['school_level'];
        if (!isset(self::LEVEL_GRADES[$level])) {
            $errors['school_level'] = 'Choose High School, Senior High or College.';
        } elseif (!ctype_digit($data['grade_level']) || !in_array((int)$data['grade_level'], self::LEVEL_GRADES[$level], true)) {
            $errors['grade_level'] = $level === 'College'
                ? 'College students must be in year 1 to 4.'
                : 'Choose a grade that belongs to ' . $level . ' (' . implode(', ', self::LEVEL_GRADES[$level]) . ').';
        }

        if ($level === 'College' && !in_array($data['course'], self::COURSES, true)) {
            $errors['course'] = 'Choose the student\'s college course.';
        }

        if (!in_array($data['section'], self::SECTIONS, true)) {
            $errors['section'] = 'Choose a section from A to F.';
        }

        return $errors;
    }
}
