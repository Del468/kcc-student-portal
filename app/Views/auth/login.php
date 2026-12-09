<section class="auth-card">
  <p class="eyebrow">WELCOME BACK</p>
  <h1>Sign in</h1>
  <p class="subheading mb-4">Use your student or administrator account.</p>

  <?php if ($error): ?>
    <div class="alert alert-danger" role="alert"><?= $escape($error) ?></div>
  <?php endif; ?>

  <form method="post" action="<?= $escape($basePath) ?>/login">
    <input type="hidden" name="_token" value="<?= $escape($token) ?>">
    <div class="mb-3">
      <label class="form-label" for="email">Email</label>
      <input class="form-control" id="email" type="email" name="email" autocomplete="username"
             value="<?= $escape($email) ?>" required autofocus>
    </div>
    <div class="mb-4">
      <label class="form-label" for="password">Password</label>
      <input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required>
    </div>
    <button class="btn btn-primary w-100" type="submit">Sign in</button>
  </form>

  <div class="auth-links">
    <span>New student?</span>
    <a href="<?= $escape($basePath) ?>/register">Create an account</a>
  </div>
  <?php if (!$adminExists): ?>
    <div class="alert alert-info mt-3 mb-0">
      No administrator yet. <a href="<?= $escape($basePath) ?>/setup-admin">Set up the first administrator</a>.
    </div>
  <?php endif; ?>
</section>
