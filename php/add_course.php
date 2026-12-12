<?php
/* =====================================================================
   add_course.php  –  INSERT a new course (form "addCourseForm" in
   pages/courses.html, button "Save to database")
   1. Read and check every field again on the server.
   2. INSERT INTO courses (prepared statement = safe from SQL injection).
   3. Show the saved values and the whole courses table (Course objects).
   ===================================================================== */
require 'db.php';
require 'layout.php';
require 'Course.php';

// the three semesters of the select box
$semesters = ['fall_2026' => 'Fall 2026', 'spring_2027' => 'Spring 2027', 'summer_2027' => 'Summer 2027'];
$dayNames = ['sun' => 'Sun', 'mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu'];

$semesterKey = field('course_semester');
$code = strtoupper(field('course_code'));
$name = field('course_name');
$instructor = field('course_instructor');
$credits = field('course_credits');
$days = listField('course_days', array_keys($dayNames));
$start = field('course_start');
$end = field('course_end');
$mode = field('course_mode', 'on_campus');
$color = field('course_color', '#2474e5');
$url = field('course_url');

// ---- server-side validation (the same rules as the form)
$errors = [];
if (!isset($semesters[$semesterKey])) {
    $errors[] = 'Please choose a semester.';
}
if ($code !== '' && !preg_match('/^[A-Z]{3,4}[0-9]{4}$/', $code)) {
    $errors[] = 'The course code must be 3–4 letters followed by 4 digits, e.g. COMP3401.';
}
if ($name === '' || strlen($name) > 80) {
    $errors[] = 'Please enter the course name (at most 80 characters).';
}
if (!ctype_digit((string) $credits) || $credits < 1 || $credits > 6) {
    $errors[] = 'Credit hours must be a whole number from 1 to 6.';
}
if (($start !== '' && !isTime($start)) || ($end !== '' && !isTime($end))) {
    $errors[] = 'Please use a correct time.';
} elseif ($start !== '' && $end !== '' && $end <= $start) {
    $errors[] = 'The class must end after it starts.';
}
if (!in_array($mode, ['on_campus', 'online'])) {
    $errors[] = 'Please choose the mode.';
}
if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
    $color = '#2474e5';
}
if ($url !== '' && !filter_var($url, FILTER_VALIDATE_URL)) {
    $errors[] = 'The course page must be a full link that starts with http:// or https://.';
}

// ---- the code must be new (UNIQUE in the table)
if (count($errors) === 0 && $code !== '') {
    $check = $conn->prepare('SELECT id FROM courses WHERE code = ?');
    $check->bind_param('s', $code);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $errors[] = 'A course with the code ' . $code . ' is already in the database.';
    }
}

pageTop('Add a course', 'The new course is saved in the courses table of the database.');

if (count($errors) > 0) {
    showErrors($errors, '../pages/courses.html');
} else {
    // ---- INSERT
    $semesterName = $semesters[$semesterKey];
    $codeValue = ($code === '') ? null : $code;
    $instructorValue = ($instructor === '') ? 'TBA' : $instructor;
    $daysText = implode(',', $days);
    $startValue = ($start === '') ? null : $start;
    $endValue = ($end === '') ? null : $end;
    $urlValue = ($url === '') ? null : $url;
    $creditsValue = (int) $credits;

    $stmt = $conn->prepare('INSERT INTO courses (semester, code, name, instructor, credits, class_days, start_time, end_time, mode, color, url)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('ssssissssss', $semesterName, $codeValue, $name, $instructorValue, $creditsValue,
        $daysText, $startValue, $endValue, $mode, $color, $urlValue);
    $stmt->execute();
    $newId = $conn->insert_id;               // the AUTO_INCREMENT id of the new row

    // ---- show what was saved
    $dayText = [];
    foreach ($days as $d) {
        $dayText[] = $dayNames[$d];
    }
    ?>
    <div class="alert alert-success" role="alert">The course <strong><?php echo h($name); ?></strong> was saved with id <?php echo $newId; ?>.</div>
    <div class="row g-4">
      <div class="col-lg-5">
        <table class="table table-bordered table-sm">
          <caption class="caption-top">Saved values</caption>
          <tbody>
            <tr><th scope="row">Semester</th><td><?php echo h($semesterName); ?></td></tr>
            <tr><th scope="row">Code</th><td><?php echo h($code === '' ? '-' : $code); ?></td></tr>
            <tr><th scope="row">Name</th><td><?php echo h($name); ?></td></tr>
            <tr><th scope="row">Instructor</th><td><?php echo h($instructorValue); ?></td></tr>
            <tr><th scope="row">Credit hours</th><td><?php echo $creditsValue; ?></td></tr>
            <tr><th scope="row">Class days</th><td><?php echo h(count($dayText) > 0 ? implode(', ', $dayText) : 'Not set'); ?></td></tr>
            <tr><th scope="row">Time</th><td><?php echo ($start !== '' && $end !== '') ? h(niceTime($start) . ' – ' . niceTime($end)) : 'Not set'; ?></td></tr>
            <tr><th scope="row">Mode</th><td><?php echo $mode === 'online' ? 'Online' : 'On campus'; ?></td></tr>
            <tr><th scope="row">Colour tag</th><td><span class="badge border text-bg-light"><?php echo h($color); ?></span></td></tr>
            <tr><th scope="row">Course page</th><td><?php echo $urlValue === null ? 'Not set' : '<a href="' . h($url) . '">' . h($url) . '</a>'; ?></td></tr>
          </tbody>
        </table>
      </div>
      <div class="col-lg-7">
        <h2 class="h5">All courses in the database</h2>
        <?php displayCourses(loadCourses($conn), $newId); ?>
      </div>
    </div>
    <a class="btn btn-outline-primary mt-3" href="../pages/courses.html">&#8592; Back to the Courses page</a>
    <?php
}
pageBottom();
