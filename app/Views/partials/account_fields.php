<div class="form-section-title">Account</div>
<div class="row g-3 mb-4">
  <div class="col-12">
    <label class="form-label" for="email">Email *</label>
    <input class="form-control<?= $invalid('email') ?>" id="email" type="email" name="email" maxlength="190"
           autocomplete="email" value="<?= $escape($student['email'] ?? '') ?>" required<?= $describedBy('email') ?>>
    <?= $fieldError('email') ?>
  </div>
  <div class="col-md-6">
    <label class="form-label" for="password">Password *</label>
    <input class="form-control<?= $invalid('password') ?>" id="password" type="password" name="password"
           minlength="<?= \App\Models\Student::MIN_PASSWORD ?>" autocomplete="new-password" required
           <?= isset($errors['password']) ? $describedBy('password') : 'aria-describedby="password-help"' ?>>
    <?= $fieldError('password') ?: '<div class="form-text" id="password-help">At least ' . \App\Models\Student::MIN_PASSWORD . ' characters.</div>' ?>
  </div>
  <div class="col-md-6">
    <label class="form-label" for="confirm_password">Confirm password *</label>
    <input class="form-control<?= $invalid('confirm_password') ?>" id="confirm_password" type="password"
           name="confirm_password" autocomplete="new-password" required<?= $describedBy('confirm_password') ?>>
    <?= $fieldError('confirm_password') ?>
  </div>
</div>
