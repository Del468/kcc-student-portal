<?php
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
$escape = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Page not found</title>
  <link href="<?= $escape($basePath) ?>/assets/app.css" rel="stylesheet">
</head>
<body>
  <main class="error-page">
    <p class="eyebrow">404 ERROR</p>
    <h1>Page not found</h1>
    <p>That page or student record could not be found.</p>
    <a class="btn btn-primary" href="<?= $escape($basePath) ?>/students">
      Return to student records
    </a>
  </main>
</body>
</html>
