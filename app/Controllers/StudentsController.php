<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Student;

final class StudentsController extends Controller
{
    /** READ: list students, with search and level/grade/course/section filters. */
    public function index(): void
    {
        $user = $this->requireLogin();
        $isAdmin = $user['role'] === 'admin';
        $filters = [
            'q' => trim((string)($_GET['q'] ?? '')),
            'level' => (string)($_GET['level'] ?? ''),
            'grade' => (string)($_GET['grade'] ?? ''),
            'course' => (string)($_GET['course'] ?? ''),
            'section' => (string)($_GET['section'] ?? ''),
            'status' => $isAdmin ? (string)($_GET['status'] ?? '') : '',
        ];

        $students = $isAdmin ? Student::all() : Student::approved();
        $students = array_values(array_filter($students, static function (array $row) use ($filters): bool {
            $name = $row['first_name'] . ' ' . ($row['middle_name'] ?? '') . ' ' . $row['last_name'] . ' ' . ($row['suffix'] ?? '');
            return ($filters['q'] === '' || stripos($name . ' ' . $row['email'], $filters['q']) !== false)
                && ($filters['level'] === '' || $row['school_level'] === $filters['level'])
                && ($filters['grade'] === '' || (string)$row['grade_level'] === $filters['grade'])
                && ($filters['course'] === '' || $row['course'] === $filters['course'])
                && ($filters['section'] === '' || $row['section'] === $filters['section'])
                && ($filters['status'] === '' || $row['approval_status'] === $filters['status']);
        }));

        $groups = [];
        $courseCounts = [];
        foreach ($students as $row) {
            $program = $row['school_level'] === 'College'
                ? ($row['course'] ?? 'No course')
                : $row['school_level'] . ' · Grade ' . $row['grade_level'];
            $groups[$row['school_level']][$program][$row['section']][] = $row;
            if ($row['school_level'] === 'College' && $row['course']) {
                $courseCounts[$row['course']] = ($courseCounts[$row['course']] ?? 0) + 1;
            }
        }

        $this->render('students/index', [
            'title' => 'Student records',
            'students' => $students,
            'groups' => $groups,
            'courseCounts' => $courseCounts,
            'filters' => $filters,
            'isAdmin' => $isAdmin,
            'pendingCount' => $isAdmin ? Student::countPending() : 0,
        ]);
    }

    /** CREATE: admins add a student account (approved right away). */
    public function create(): void
    {
        $this->requireLogin('admin');
        $errors = [];
        $student = Student::clean([], true);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $student = Student::clean($_POST, true);
            $errors = Student::validate($student, true);
            if (!$errors) {
                Student::create($student, 'approved');
                $this->flash("{$student['first_name']} {$student['last_name']} was added.");
                $this->redirect();
            }
        }
        $student['password'] = $student['confirm_password'] = '';
        $this->render('students/form', ['title' => 'Add student', 'student' => $student, 'errors' => $errors, 'editing' => false]);
    }

    /** UPDATE: admins edit anyone; students edit only their own record. */
    public function edit(int $id): void
    {
        $user = $this->requireLogin();
        if ($user['role'] !== 'admin' && $user['id'] !== $id) {
            self::abort(403, 'Not allowed', 'You can only edit your own student record.');
        }
        $existing = Student::find($id);
        if (!$existing) {
            self::abort(404, 'Student not found', 'That student record does not exist or was deleted.');
        }

        $errors = [];
        $student = $existing;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $student = Student::clean($_POST) + $existing;
            $errors = Student::validate($student);
            if (!$errors) {
                Student::update($id, $student);
                $this->flash('Student details updated.');
                $this->redirect();
            }
        }
        $this->render('students/form', ['title' => 'Edit student', 'student' => $student, 'errors' => $errors, 'editing' => true]);
    }

    /** DELETE: admins delete anyone; a student deleting their own record is signed out. */
    public function delete(int $id): void
    {
        $user = $this->requireLogin();
        if ($user['role'] !== 'admin' && $user['id'] !== $id) {
            self::abort(403, 'Not allowed', 'You can only delete your own student record.');
        }
        $this->verifyCsrf();
        if (!Student::delete($id)) {
            self::abort(404, 'Student not found', 'That student record was already deleted.');
        }
        if ($user['role'] === 'student') {
            Auth::logout();
            $this->flash('Your student record was deleted and you have been signed out.');
            $this->redirect('/login');
        }
        $this->flash('Student record deleted.');
        $this->redirect();
    }
}
