<a class="back-link" href="<?= $escape($basePath) ?>/students">← Back to records</a>

<section class="form-wrap">
  <p class="eyebrow"><?= $editing ? 'UPDATE STUDENT' : 'NEW RECORD' ?></p>
  <h1><?= $editing ? 'Edit student' : 'Add a student' ?></h1>
  <p class="subheading mb-4">
    <?= $editing
        ? 'Update the details below. The email address cannot be changed here.'
        : 'Create a student account. Students added by an administrator are approved right away and can sign in with this email and password.' ?>
  </p>

  <?php require dirname(__DIR__) . '/partials/error_summary.php'; ?>

  <form class="form-panel" method="post" novalidate
        action="<?= $escape($basePath) ?>/students/<?= $editing ? 'edit/' . (int)$student['id'] : 'create' ?>">
    <input type="hidden" name="_token" value="<?= $escape($token) ?>">

    <?php if ($editing): ?>
      <div class="mb-4">
        <label class="form-label" for="email_display">Email</label>
        <input class="form-control" id="email_display" value="<?= $escape($student['email'] ?? '') ?>" readonly>
      </div>
    <?php else: ?>
      <?php require dirname(__DIR__) . '/partials/account_fields.php'; ?>
    <?php endif; ?>

    <?php require dirname(__DIR__) . '/partials/student_fields.php'; ?>

    <p class="required-note mt-3 mb-0">* Required fields</p>
    <div class="form-actions">
      <a class="btn btn-outline-secondary" href="<?= $escape($basePath) ?>/students">Cancel</a>
      <button class="btn btn-primary px-4" type="submit"><?= $editing ? 'Save changes' : 'Create student' ?></button>
    </div>
  </form>
</section>
