<section class="page-intro">
  <div>
    <h1>Pending approvals</h1>
    <p>Students who registered and are waiting for an administrator's decision.</p>
  </div>
  <a class="btn btn-primary" href="<?= $escape($basePath) ?>/students/create"><span aria-hidden="true">＋</span> Add student</a>
</section>

<form class="records-search" method="get" action="<?= $escape($basePath) ?>/admin" role="search">
  <label class="visually-hidden" for="pending-search">Search pending registrations</label>
  <input id="pending-search" class="form-control" type="search" name="q" value="<?= $escape($search) ?>" placeholder="Search by name or email">
  <button class="btn btn-primary" type="submit">Search</button>
  <?php if ($search !== ''): ?><a class="btn btn-outline-secondary" href="<?= $escape($basePath) ?>/admin">Clear</a><?php endif; ?>
</form>

<section class="records-card">
  <div class="records-heading">
    <div>
      <h2>Waiting for review</h2>
      <p>Approve to let the student sign in, or decline the registration.</p>
    </div>
    <span class="count-pill"><?= count($students) ?> pending</span>
  </div>

  <?php if (!$students): ?>
    <div class="empty-state">
      <span class="empty-icon" aria-hidden="true">✓</span>
      <h3><?= $search !== '' ? 'No matches' : 'All caught up' ?></h3>
      <p><?= $search !== '' ? 'No pending registration matches “' . $escape($search) . '”.' : 'There are no registrations waiting for approval.' ?></p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>STUDENT</th><th>CLASS</th><th>REGISTERED</th><th class="text-end">DECISION</th></tr></thead>
        <tbody>
        <?php foreach ($students as $student): ?>
          <?php $name = $student['first_name'] . ' ' . $student['last_name']; ?>
          <tr>
            <td>
              <div class="student-cell">
                <span class="avatar" aria-hidden="true"><?= $escape(mb_strtoupper(mb_substr($student['first_name'], 0, 1))) ?></span>
                <span><span class="student-name d-block"><?= $escape($name) ?></span><small class="text-muted"><?= $escape($student['email']) ?></small></span>
              </div>
            </td>
            <td>
              <?= $escape($student['school_level'] === 'College' ? $student['course'] . ' · Year ' . $student['grade_level'] : $student['school_level'] . ' · Grade ' . $student['grade_level']) ?>
              · Section <?= $escape($student['section']) ?>
            </td>
            <td><span class="reg-date"><?= $escape(date('M j, Y', strtotime((string)$student['created_at']))) ?></span><span class="reg-time"><?= $escape(date('g:i A', strtotime((string)$student['created_at']))) ?></span></td>
            <td class="text-end text-nowrap">
              <form class="d-inline" method="post" action="<?= $escape($basePath) ?>/admin/approve/<?= (int)$student['id'] ?>">
                <input type="hidden" name="_token" value="<?= $escape($token) ?>">
                <button class="btn btn-sm btn-primary" type="submit">Approve<span class="visually-hidden"> <?= $escape($name) ?></span></button>
              </form>
              <form class="d-inline" method="post" action="<?= $escape($basePath) ?>/admin/decline/<?= (int)$student['id'] ?>"
                    onsubmit="return confirm('Decline the registration for <?= $escape(addslashes($name)) ?>?')">
                <input type="hidden" name="_token" value="<?= $escape($token) ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit">Decline<span class="visually-hidden"> <?= $escape($name) ?></span></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
