<?php
/* =====================================================================
   add_semester.php  –  INSERT a new semester (form "addSemesterForm"
   in pages/courses.html) and show every semester of the database.
   ===================================================================== */
require 'db.php';
require 'layout.php';

$termNames = ['fall' => 'Fall', 'spring' => 'Spring', 'summer' => 'Summer'];

$term = field('semester_term');
$year = field('semester_year');
$startDate = field('semester_start');
$endDate = field('semester_end');
$notes = field('semester_notes');
$active = (field('semester_active') === 'yes') ? 1 : 0;

// ---- server-side validation
$errors = [];
if (!isset($termNames[$term])) {
    $errors[] = 'Please choose the term.';
}
if (!ctype_digit((string) $year) || $year < 2020 || $year > 2040) {
    $errors[] = 'The year must be between 2020 and 2040.';
}
if (!isDate($startDate) || !isDate($endDate)) {
    $errors[] = 'Please choose a correct start date and end date.';
} elseif ($endDate <= $startDate) {
    $errors[] = 'The end date must be after the start date.';
}
if (strlen($notes) > 300) {
    $errors[] = 'The notes can have at most 300 characters.';
}

// ---- the same term and year must not exist already (UNIQUE key)
if (count($errors) === 0) {
    $check = $conn->prepare('SELECT id FROM semesters WHERE term = ? AND year = ?');
    $check->bind_param('si', $term, $year);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $errors[] = $termNames[$term] . ' ' . $year . ' is already in the database.';
    }
}

pageTop('Add a semester', 'Academic terms saved in the semesters table.');

if (count($errors) > 0) {
    showErrors($errors, '../pages/courses.html');
} else {
    // only ONE semester can be active: switch the others off first (UPDATE)
    if ($active === 1) {
        $conn->query('UPDATE semesters SET is_active = FALSE');
    }
    $notesValue = ($notes === '') ? null : $notes;
    $yearValue = (int) $year;
    $stmt = $conn->prepare('INSERT INTO semesters (term, year, start_date, end_date, notes, is_active) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sisssi', $term, $yearValue, $startDate, $endDate, $notesValue, $active);
    $stmt->execute();
    $newId = $conn->insert_id;
    echo '<div class="alert alert-success" role="alert">' . h($termNames[$term] . ' ' . $year) . ' was added.</div>';

    // ---- SELECT all semesters, newest first
    $result = $conn->query('SELECT * FROM semesters ORDER BY start_date DESC');
    ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <caption><?php echo $result->num_rows; ?> semesters in the database</caption>
        <thead class="table-primary"><tr><th scope="col">Semester</th><th scope="col">Starts</th><th scope="col">Ends</th><th scope="col">Weeks</th><th scope="col">Notes</th><th scope="col">Status</th></tr></thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()) {
            // number of weeks between the two dates
            $weeks = round((strtotime($row['end_date']) - strtotime($row['start_date'])) / (7 * 24 * 3600));
            $class = ((int) $row['id'] === $newId) ? ' class="table-success"' : '';
            ?>
          <tr<?php echo $class; ?>>
            <td><?php echo h($termNames[$row['term']] . ' ' . $row['year']); ?></td>
            <td><?php echo h(niceDate($row['start_date'])); ?></td>
            <td><?php echo h(niceDate($row['end_date'])); ?></td>
            <td class="text-end"><?php echo $weeks; ?></td>
            <td><?php echo h($row['notes'] ?? ''); ?></td>
            <td><?php echo $row['is_active'] ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Not active</span>'; ?></td>
          </tr>
        <?php } ?>
        </tbody>
      </table>
    </div>
    <a class="btn btn-outline-primary" href="../pages/courses.html">&#8592; Back to the Courses page</a>
    <?php
}
pageBottom();
