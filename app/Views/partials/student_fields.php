<?php
use App\Models\Student;

$level = $student['school_level'] ?? '';
$gradeValue = (string)($student['grade_level'] ?? '');
?>
<div class="form-section-title">Personal details</div>
<div class="row g-3 mb-4">
  <?php foreach ([
      ['first_name', 'First name', true, 100, 'given-name'],
      ['middle_name', 'Middle name', false, 100, 'additional-name'],
      ['last_name', 'Last name', true, 100, 'family-name'],
      ['suffix', 'Suffix', false, 20, 'honorific-suffix'],
  ] as [$field, $label, $required, $max, $autocomplete]): ?>
    <div class="col-md-6">
      <label class="form-label" for="<?= $field ?>"><?= $label ?><?= $required ? ' *' : ' <span class="optional">(optional)</span>' ?></label>
      <input class="form-control<?= $invalid($field) ?>" id="<?= $field ?>" name="<?= $field ?>" maxlength="<?= $max ?>"
             autocomplete="<?= $autocomplete ?>" value="<?= $escape($student[$field] ?? '') ?>"
             <?= $required ? 'required' : '' ?><?= $describedBy($field) ?>>
      <?= $fieldError($field) ?>
    </div>
  <?php endforeach; ?>

  <div class="col-md-6">
    <label class="form-label" for="sex">Sex *</label>
    <select class="form-select<?= $invalid('sex') ?>" id="sex" name="sex" required<?= $describedBy('sex') ?>>
      <option value="">Choose…</option>
      <?php foreach (['Male', 'Female'] as $option): ?>
        <option value="<?= $option ?>" <?= ($student['sex'] ?? '') === $option ? 'selected' : '' ?>><?= $option ?></option>
      <?php endforeach; ?>
    </select>
    <?= $fieldError('sex') ?>
  </div>

  <div class="col-md-6">
    <label class="form-label" for="birth_day">Birth date *</label>
    <input class="form-control<?= $invalid('birth_day') ?>" id="birth_day" type="date" name="birth_day"
           max="<?= date('Y-m-d') ?>" autocomplete="bday" value="<?= $escape($student['birth_day'] ?? '') ?>"
           required<?= $describedBy('birth_day') ?>>
    <?= $fieldError('birth_day') ?>
  </div>
</div>

<div class="form-section-title">Class</div>
<div class="row g-3" data-class-fields>
  <div class="col-md-6">
    <label class="form-label" for="school_level">School level *</label>
    <select class="form-select<?= $invalid('school_level') ?>" id="school_level" name="school_level" required<?= $describedBy('school_level') ?>>
      <option value="">Choose…</option>
      <?php foreach (array_keys(Student::LEVEL_GRADES) as $option): ?>
        <option value="<?= $option ?>" <?= $level === $option ? 'selected' : '' ?>><?= $option ?></option>
      <?php endforeach; ?>
    </select>
    <?= $fieldError('school_level') ?>
  </div>

  <div class="col-md-6">
    <label class="form-label" for="grade_level">Grade / year *</label>
    <select class="form-select<?= $invalid('grade_level') ?>" id="grade_level" name="grade_level" required<?= $describedBy('grade_level') ?>>
      <option value="">Choose…</option>
      <?php foreach (Student::LEVEL_GRADES as $levelName => $grades): ?>
        <optgroup label="<?= $levelName ?>" data-level="<?= $levelName ?>">
          <?php foreach ($grades as $grade): ?>
            <option value="<?= $grade ?>" <?= $level === $levelName && $gradeValue === (string)$grade ? 'selected' : '' ?>>
              <?= $levelName === 'College' ? 'Year ' . $grade : 'Grade ' . $grade ?>
            </option>
          <?php endforeach; ?>
        </optgroup>
      <?php endforeach; ?>
    </select>
    <?= $fieldError('grade_level') ?>
  </div>

  <div class="col-md-6" data-course-field>
    <label class="form-label" for="course">Course <span class="optional">(college only)</span></label>
    <select class="form-select<?= $invalid('course') ?>" id="course" name="course"<?= $describedBy('course') ?>>
      <option value="">Not applicable</option>
      <?php foreach (Student::COURSES as $course): ?>
        <option value="<?= $escape($course) ?>" <?= ($student['course'] ?? '') === $course ? 'selected' : '' ?>><?= $escape($course) ?></option>
      <?php endforeach; ?>
    </select>
    <?= $fieldError('course') ?>
  </div>

  <div class="col-md-6">
    <label class="form-label" for="section">Section *</label>
    <select class="form-select<?= $invalid('section') ?>" id="section" name="section" required<?= $describedBy('section') ?>>
      <option value="">Choose…</option>
      <?php foreach (Student::SECTIONS as $section): ?>
        <option value="<?= $section ?>" <?= ($student['section'] ?? '') === $section ? 'selected' : '' ?>>Section <?= $section ?></option>
      <?php endforeach; ?>
    </select>
    <?= $fieldError('section') ?>
  </div>
</div>
