<?php
// Standalone error page (no sidebar), used by Controller::abort().
$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $escape($title) ?> | KCC Student Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= $escape($basePath) ?>/assets/app.css" rel="stylesheet">
</head>
<body>
  <div class="auth-shell">
    <main class="auth-main">
      <section class="auth-card text-center">
        <p class="eyebrow">ERROR <?= (int)$status ?></p>
        <h1><?= $escape($title) ?></h1>
        <p class="subheading mb-4"><?= $escape($message) ?></p>
        <a class="btn btn-primary" href="<?= $escape($basePath) ?>/students">Go to student records</a>
      </section>
    </main>
  </div>
</body>
</html>
