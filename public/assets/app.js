// Keeps the Grade/Year and Course choices in step with the chosen School level.
// The server checks the same rules, so the form still works if JavaScript is off.
document.querySelectorAll('[data-class-fields]').forEach(function (group) {
  var level = group.querySelector('#school_level');
  var grade = group.querySelector('#grade_level');
  var course = group.querySelector('#course');
  var courseField = group.querySelector('[data-course-field]');
  if (!level || !grade || !course) return;

  function sync() {
    var chosen = level.value;
    grade.querySelectorAll('optgroup').forEach(function (optgroup) {
      var match = !chosen || optgroup.dataset.level === chosen;
      optgroup.hidden = !match;
      optgroup.disabled = !match;
    });
    var selected = grade.selectedOptions[0];
    if (selected && selected.parentElement.disabled) grade.value = '';

    var isCollege = chosen === 'College';
    course.disabled = !isCollege;
    course.required = isCollege;
    if (!isCollege) course.value = '';
    courseField.classList.toggle('opacity-50', !isCollege);
  }

  level.addEventListener('change', sync);
  sync();
});

// After a failed submit, move keyboard focus to the error summary.
var summary = document.querySelector('.error-summary');
if (summary) summary.focus();
