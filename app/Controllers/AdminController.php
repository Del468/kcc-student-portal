<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Student;

final class AdminController extends Controller
{
    public function index(): void
    {
        $this->requireLogin('admin');
        $search = trim((string)($_GET['q'] ?? ''));
        $this->render('admin/index', [
            'title' => 'Pending approvals',
            'students' => Student::pending($search),
            'search' => $search,
        ]);
    }

    public function approve(int $id): void
    {
        $this->decide($id, 'approved');
    }

    public function decline(int $id): void
    {
        $this->decide($id, 'declined');
    }

    private function decide(int $id, string $status): void
    {
        $this->requireLogin('admin');
        $this->verifyCsrf();
        $student = Student::find($id);
        if ($student && Student::setStatus($id, $status)) {
            $name = $student['first_name'] . ' ' . $student['last_name'];
            $this->flash($status === 'approved' ? "{$name} was approved and can now sign in." : "{$name}'s registration was declined.");
        } else {
            $this->flash('That registration was already handled or no longer exists.');
        }
        $this->redirect('/admin');
    }
}
