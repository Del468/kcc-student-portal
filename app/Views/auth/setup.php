<section class="auth-card">
  <p class="eyebrow">FIRST-TIME SETUP</p>
  <h1>Create the administrator</h1>
  <p class="subheading mb-4">This account approves student registrations and manages all records. This page closes after setup.</p>

  <?php require dirname(__DIR__) . '/partials/error_summary.php'; ?>

  <form method="post" action="<?= $escape($basePath) ?>/setup-admin" novalidate>
    <input type="hidden" name="_token" value="<?= $escape($token) ?>">
    <?php $student = ['email' => $email]; require dirname(__DIR__) . '/partials/account_fields.php'; ?>
    <button class="btn btn-primary w-100" type="submit">Create administrator</button>
  </form>
</section>
