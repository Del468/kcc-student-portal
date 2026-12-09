<?php
use App\Models\Student;

// Small view helpers shared by every page.
$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$invalid = static fn(string $field): string => isset($errors[$field]) ? ' is-invalid' : '';
$describedBy = static fn(string $field): string => isset($errors[$field])
    ? ' aria-invalid="true" aria-describedby="' . $field . '-error"' : '';
$fieldError = static fn(string $field): string => isset($errors[$field])
    ? '<div class="invalid-feedback" id="' . $field . '-error">' . $escape($errors[$field]) . '</div>' : '';

// Logo: a local public/assets/kcc-logo.png wins; otherwise the hosted KCC logo; the bundled SVG is the offline fallback.
$logoRemote = 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRAbOx2kvPXxgTNWxcFTZE2nhskGDymOXPPYz7c0DPRCg&s=10';
$logoFallback = $basePath . '/assets/kcc-logo.svg';
$logoSrc = is_file(dirname(__DIR__, 3) . '/public/assets/kcc-logo.png')
    ? $basePath . '/assets/kcc-logo.png'
    : $logoRemote;
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$currentPath = trim(substr(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', strlen($basePath)), '/');
$navClass = static fn(string $path): string => $currentPath === $path ? 'nav-item active' : 'nav-item';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Kabankalan Catholic College student records portal">
  <title><?= $escape($title) ?> | KCC Student Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" href="<?= $escape($logoSrc) ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= $escape($basePath) ?>/assets/app.css" rel="stylesheet">
</head>
<body>
<?php if (!$currentUser): ?>
<div class="auth-shell">
  <a class="brand auth-brand" href="<?= $escape($basePath) ?>/login">
    <img class="brand-logo" src="<?= $escape($logoSrc) ?>" alt="KCC logo" onerror="this.onerror=null;this.src='<?= $escape($logoFallback) ?>'">
    <span class="brand-copy">Kabankalan Catholic College<small>STUDENT RECORDS PORTAL</small></span>
  </a>
  <main class="auth-main">
    <?php if ($flash): ?><div class="alert alert-success" role="status"><?= $escape($flash) ?></div><?php endif; ?>
<?php else: ?>
<div class="app-shell">
  <header class="topbar">
    <a class="brand" href="<?= $escape($basePath) ?>/students">
      <img class="brand-logo" src="<?= $escape($logoSrc) ?>" alt="KCC logo" onerror="this.onerror=null;this.src='<?= $escape($logoFallback) ?>'">
      <span class="brand-copy">Kabankalan Catholic College<small>STUDENT RECORDS PORTAL</small></span>
    </a>
    <form class="top-search" method="get" action="<?= $escape($basePath) ?>/students" role="search">
      <svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <label class="visually-hidden" for="top-search">Search students</label>
      <input id="top-search" type="search" name="q" placeholder="Search students by name or email">
    </form>
    <div class="top-user">
      <span class="user-chip">
        <span class="status-check" aria-hidden="true"><?= $currentUser['role'] === 'admin' ? 'A' : 'S' ?></span>
        <span><strong><?= $currentUser['role'] === 'admin' ? 'Administrator' : 'Student' ?></strong><small class="text-break"><?= $escape($currentUser['email']) ?></small></span>
      </span>
      <form method="post" action="<?= $escape($basePath) ?>/logout">
        <input type="hidden" name="_token" value="<?= $escape($token) ?>">
        <button class="btn btn-outline-secondary" type="submit">Log out</button>
      </form>
    </div>
  </header>
  <div class="app-body">
  <aside class="sidebar">
    <p class="nav-label">WORKSPACE</p>
    <nav aria-label="Main navigation">
      <a class="<?= $navClass('students') ?>" href="<?= $escape($basePath) ?>/students"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M21 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg>All students</a>
      <?php if ($currentUser['role'] === 'admin'): ?>
        <a class="<?= $navClass('admin') ?>" href="<?= $escape($basePath) ?>/admin"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Pending approvals</a>
        <a class="<?= $navClass('students/create') ?>" href="<?= $escape($basePath) ?>/students/create"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Add student</a>
      <?php else: ?>
        <a class="<?= $navClass('students/edit/' . $currentUser['id']) ?>" href="<?= $escape($basePath) ?>/students/edit/<?= (int)$currentUser['id'] ?>"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>My record</a>
      <?php endif; ?>

      <p class="nav-label mt-3">BROWSE BY CLASS</p>
      <?php foreach (['High School', 'Senior High'] as $levelName): ?>
        <details class="side-group">
          <summary><?= $levelName ?></summary>
          <?php foreach (Student::LEVEL_GRADES[$levelName] as $grade): ?>
            <details class="side-subgroup"><summary>Grade <?= $grade ?></summary>
              <?php foreach (Student::SECTIONS as $section): ?>
                <a href="<?= $escape($basePath) ?>/students?level=<?= rawurlencode($levelName) ?>&amp;grade=<?= $grade ?>&amp;section=<?= $section ?>">Section <?= $section ?></a>
              <?php endforeach; ?>
            </details>
          <?php endforeach; ?>
        </details>
      <?php endforeach; ?>
      <details class="side-group"><summary>College</summary>
        <?php foreach (Student::COURSES as $course): ?>
          <details class="side-subgroup"><summary><?= $escape($course) ?></summary>
            <?php foreach (Student::SECTIONS as $section): ?>
              <a href="<?= $escape($basePath) ?>/students?level=College&amp;course=<?= rawurlencode($course) ?>&amp;section=<?= $section ?>">Section <?= $section ?></a>
            <?php endforeach; ?>
          </details>
        <?php endforeach; ?>
      </details>
    </nav>
  </aside>
  <section class="workspace">
    <main class="workspace-main">
      <?php if ($flash): ?><div class="alert alert-success" role="status"><?= $escape($flash) ?></div><?php endif; ?>
<?php endif; ?>
