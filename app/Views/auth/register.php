<section class="auth-card auth-card-wide">
  <p class="eyebrow">NEW STUDENT</p>
  <h1>Create your student account</h1>
  <p class="subheading mb-4">After you submit, an administrator reviews your details. You can sign in once your account is approved.</p>

  <?php require dirname(__DIR__) . '/partials/error_summary.php'; ?>

  <form method="post" action="<?= $escape($basePath) ?>/register" novalidate>
    <input type="hidden" name="_token" value="<?= $escape($token) ?>">
    <?php require dirname(__DIR__) . '/partials/account_fields.php'; ?>
    <?php require dirname(__DIR__) . '/partials/student_fields.php'; ?>
    <p class="required-note mt-3 mb-0">* Required fields</p>
    <div class="form-actions">
      <a class="btn btn-outline-secondary" href="<?= $escape($basePath) ?>/login">Back to sign in</a>
      <button class="btn btn-primary px-4" type="submit">Submit for approval</button>
    </div>
  </form>
</section>
