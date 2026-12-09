# Kabankalan Catholic College Student Portal

KCC student portal with student registration, administrator approval, account-scoped editing/deletion, search, and grouping by school level, grade/course, and section.

## Requirements

- PHP 8.1+ with PDO MySQL and `mbstring`
- MySQL or MariaDB
- Apache with `mod_rewrite` (XAMPP works)

## Run locally with XAMPP

1. Copy this folder to `C:\xampp\htdocs\kcc-student-portal`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Import `database/kcc_student_portal.sql` using phpMyAdmin. This creates a new, separate database named `kcc_student_portal`.
4. Set the environment values `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` if your local MySQL credentials differ from the defaults.
5. Open `http://localhost/kcc-student-portal/public/setup-admin` and create the first admin account, then use `/login`.

If the app is installed at a different URL path or your Apache setup does not honor `.htaccess`, configure the web server document root to this project's `public/` folder and enable URL rewriting.

## MVC structure

- `app/Models/Student.php` contains database queries.
- `app/Controllers/StudentsController.php` handles requests and validation.
- `app/Views/` contains the HTML views and shared layout.
- `app/Core/` contains the database connection, base controller, and router.
- `public/` is the web entry point and contains public assets.
- `database/school_db.sql` creates the database and table.

## Demo checklist

1. Show the empty student list.
2. Add a student with all fields and one with optional fields blank.
3. Edit a student's details and show the list update.
4. Try invalid or future birth dates and show server-side validation.
5. Cancel a delete, then delete a record using the confirmation prompt.
6. Show the app at a narrow/mobile screen width.

Student signups are pending until an admin approves them. Students can only view and manage their own account. Admin setup is disabled automatically after the first admin is created.

## Existing database upgrade

If you already imported the earlier project schema, select `student_db` in phpMyAdmin, open its **Import** tab, and run `database/upgrade_existing.sql` once. Do not run this upgrade twice; it adds columns to the existing students table. Back up the database first if it contains records you need to keep.

After the upgrade, visit `/setup-admin` once to create the first administrator. Student registrations remain pending until approved.
