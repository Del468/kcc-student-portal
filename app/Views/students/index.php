<?php
$activeFilters = array_filter([
    'Level' => $filters['level'],
    'Grade' => $filters['grade'] !== '' ? ($filters['level'] === 'College' ? 'Year ' : 'Grade ') . $filters['grade'] : '',
    'Course' => $filters['course'],
    'Section' => $filters['section'],
    'Status' => ucfirst($filters['status']),
    'Search' => $filters['q'] !== '' ? '“' . $filters['q'] . '”' : '',
]);
$statusBadge = ['approved' => 'text-bg-success', 'pending' => 'text-bg-warning', 'declined' => 'text-bg-secondary'];
?>
<section class="page-intro">
  <div>
    <h1>Student records</h1>
    <p><?= $isAdmin ? 'Every student account, grouped by level, class and section.' : 'Approved students grouped by class. You can edit or delete only your own record.' ?></p>
  </div>
  <?php if ($isAdmin): ?>
    <a class="btn btn-primary" href="<?= $escape($basePath) ?>/students/create"><span aria-hidden="true">＋</span> Add student</a>
  <?php else: ?>
    <a class="btn btn-primary" href="<?= $escape($basePath) ?>/students/edit/<?= (int)$currentUser['id'] ?>">Edit my record</a>
  <?php endif; ?>
</section>

<?php if ($isAdmin && $pendingCount > 0): ?>
  <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2" role="status">
    <span><strong><?= $pendingCount ?></strong> registration<?= $pendingCount === 1 ? ' is' : 's are' ?> waiting for approval.</span>
    <a class="btn btn-sm btn-outline-dark" href="<?= $escape($basePath) ?>/admin">Review now</a>
  </div>
<?php endif; ?>

<form class="records-search" method="get" action="<?= $escape($basePath) ?>/students" role="search">
  <label class="visually-hidden" for="student-search">Search students by name or email</label>
  <input id="student-search" class="form-control" type="search" name="q" value="<?= $escape($filters['q']) ?>" placeholder="Search students by name or email">
  <?php foreach (['level', 'grade', 'course', 'section'] as $key): if ($filters[$key] !== ''): ?>
    <input type="hidden" name="<?= $key ?>" value="<?= $escape($filters[$key]) ?>">
  <?php endif; endforeach; ?>
  <?php if ($isAdmin): ?>
    <label class="visually-hidden" for="status-filter">Approval status</label>
    <select id="status-filter" class="form-select status-filter" name="status" onchange="this.form.submit()">
      <option value="">All statuses</option>
      <?php foreach (['approved', 'pending', 'declined'] as $option): ?>
        <option value="<?= $option ?>" <?= $filters['status'] === $option ? 'selected' : '' ?>><?= ucfirst($option) ?></option>
      <?php endforeach; ?>
    </select>
  <?php endif; ?>
  <button class="btn btn-primary" type="submit">Search</button>
</form>

<?php if ($activeFilters): ?>
  <div class="active-filters" aria-label="Active filters">
    <?php foreach ($activeFilters as $label => $value): ?>
      <span class="badge rounded-pill text-bg-light border"><?= $escape($label) ?>: <?= $escape($value) ?></span>
    <?php endforeach; ?>
    <a href="<?= $escape($basePath) ?>/students">Clear filters</a>
  </div>
<?php endif; ?>

<section class="metrics" aria-label="Student counts">
  <article class="metric-card">
    <span class="metric-label"><?= $activeFilters ? 'MATCHING STUDENTS' : 'TOTAL STUDENTS' ?></span>
    <strong><?= count($students) ?></strong>
    <span class="metric-note"><?= $isAdmin ? 'All statuses' : 'Approved students' ?></span>
  </article>
  <?php foreach ($courseCounts as $course => $count): ?>
    <article class="metric-card"><span class="metric-label"><?= $escape($course) ?></span><strong><?= $count ?></strong><span class="metric-note">College students</span></article>
  <?php endforeach; ?>
</section>

<section class="records-card">
  <div class="records-heading">
    <div>
      <h2>Student directory</h2>
      <p>Grouped by school level, program and section</p>
    </div>
    <span class="count-pill"><?= count($students) ?> record<?= count($students) === 1 ? '' : 's' ?></span>
  </div>

  <?php if (!$students): ?>
    <div class="empty-state">
      <span class="empty-icon" aria-hidden="true">▤</span>
      <?php if ($activeFilters): ?>
        <h3>No students match</h3>
        <p>Try another name or clear the filters.</p>
        <a class="btn btn-outline-secondary" href="<?= $escape($basePath) ?>/students">Clear filters</a>
      <?php else: ?>
        <h3>No students yet</h3>
        <p><?= $isAdmin ? 'Add your first student, or approve a registration.' : 'No approved students are listed yet.' ?></p>
        <?php if ($isAdmin): ?><a class="btn btn-primary" href="<?= $escape($basePath) ?>/students/create">Add a student</a><?php endif; ?>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <?php foreach ($groups as $schoolLevel => $programs): ?>
      <h3 class="level-heading"><?= $escape($schoolLevel) ?></h3>
      <?php foreach ($programs as $program => $sections): ?>
        <section class="class-group">
          <h4><?= $escape($program) ?></h4>
          <?php ksort($sections); foreach ($sections as $section => $classmates): ?>
            <div class="section-group">
              <h5>Section <?= $escape($section) ?> <span><?= count($classmates) ?> student<?= count($classmates) === 1 ? '' : 's' ?></span></h5>
              <div class="table-responsive"><table class="table align-middle mb-0">
                <thead><tr>
                  <th>STUDENT</th><th>STUDENT ID</th><th>SEX</th><th>GRADE / YEAR</th><th>REGISTERED</th>
                  <?php if ($isAdmin): ?><th>STATUS</th><?php endif; ?>
                  <th class="text-end">ACTIONS</th>
                </tr></thead>
                <tbody>
                <?php foreach ($classmates as $student): ?>
                  <?php
                  $name = trim(preg_replace('/\s+/', ' ', $student['first_name'] . ' ' . ($student['middle_name'] ?? '') . ' ' . $student['last_name'] . ' ' . ($student['suffix'] ?? '')));
                  $isMine = $currentUser['id'] === (int)$student['id'] && !$isAdmin;
                  ?>
                  <tr<?= $isMine ? ' class="table-primary"' : '' ?>>
                    <td><div class="student-cell"><span class="avatar" aria-hidden="true"><?= $escape(mb_strtoupper(mb_substr($student['first_name'], 0, 1))) ?></span><span class="student-name"><?= $escape($name) ?><?= $isMine ? ' <small class="text-muted">(you)</small>' : '' ?></span></div></td>
                    <td><span class="id-label">#<?= (int)$student['id'] ?></span></td>
                    <td><?= $escape($student['sex']) ?></td>
                    <td><?= $student['school_level'] === 'College' ? 'Year ' : 'Grade ' ?><?= (int)$student['grade_level'] ?></td>
                    <td><span class="reg-date"><?= $escape(date('M j, Y', strtotime((string)$student['created_at']))) ?></span><span class="reg-time"><?= $escape(date('g:i A', strtotime((string)$student['created_at']))) ?></span></td>
                    <?php if ($isAdmin): ?>
                      <td><span class="badge <?= $statusBadge[$student['approval_status']] ?? 'text-bg-light' ?>"><?= $escape(ucfirst($student['approval_status'])) ?></span></td>
                    <?php endif; ?>
                    <td class="text-end text-nowrap">
                      <?php if ($isAdmin || $isMine): ?>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= $escape($basePath) ?>/students/edit/<?= (int)$student['id'] ?>">Edit<span class="visually-hidden"> <?= $escape($name) ?></span></a>
                        <form class="d-inline" method="post" action="<?= $escape($basePath) ?>/students/delete/<?= (int)$student['id'] ?>"
                              onsubmit="return confirm(<?= $escape(json_encode($isMine ? 'Delete your own record? You will be signed out and cannot sign in again.' : 'Delete ' . $name . '? This cannot be undone.')) ?>)">
                          <input type="hidden" name="_token" value="<?= $escape($token) ?>">
                          <button class="btn btn-sm btn-outline-danger" type="submit">Delete<span class="visually-hidden"> <?= $escape($name) ?></span></button>
                        </form>
                      <?php else: ?><span class="text-muted small">Classmate</span><?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
                </tbody>
              </table></div>
            </div>
          <?php endforeach; ?>
        </section>
      <?php endforeach; ?>
    <?php endforeach; ?>
  <?php endif; ?>
</section>
