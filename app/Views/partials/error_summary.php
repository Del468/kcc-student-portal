<?php if ($errors): ?>
  <div class="alert alert-danger error-summary" role="alert" tabindex="-1" aria-labelledby="error-summary-title">
    <strong id="error-summary-title">Please fix <?= count($errors) === 1 ? 'this' : 'these ' . count($errors) ?> before continuing:</strong>
    <ul class="mb-0 mt-1">
      <?php foreach ($errors as $field => $message): ?>
        <li><a href="#<?= $escape($field) ?>"><?= $escape($message) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
