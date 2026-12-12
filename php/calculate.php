<?php
/* =====================================================================
   calculate.php  –  Study hours calculator on the server
   Receives the "calcForm" of pages/calculate.html (POST).
   Does the SAME calculation as js/calculate.js, but in PHP, saves the
   result in the study_plans table (INSERT) and shows the last five
   calculations (SELECT ... LIMIT 5).
   ===================================================================== */
require 'db.php';
require 'layout.php';

$credits = field('calc_credits');
$assignments = field('calc_assignments');
$exams = field('calc_exams');
$difficulty = field('calc_difficulty');
$available = field('calc_available');
$days = field('calc_days', '5');
$hasProject = field('calc_project') === 'yes';

// ---- check the numbers and their ranges
$errors = [];
$rules = [
    'Credit hours' => [$credits, 1, 21],
    'Assignments' => [$assignments, 0, 20],
    'Exams' => [$exams, 0, 6],
    'Available hours' => [$available, 1, 80],
    'Study days' => [$days, 5, 7],
];
foreach ($rules as $label => $rule) {
    list($value, $min, $max) = $rule;
    if (!ctype_digit((string) $value) || $value < $min || $value > $max) {
        $errors[] = $label . ' must be a whole number from ' . $min . ' to ' . $max . '.';
    }
}
if (!in_array($difficulty, ['easy', 'medium', 'hard'])) {
    $errors[] = 'Please choose how hard your courses are.';
}

pageTop('Study hours calculator', 'The calculation was done by PHP on the server and saved in the database.');

if (count($errors) > 0) {
    showErrors($errors, '../pages/calculate.html');
} else {
    // ---- the formula (the same as calculate.js)
    $courseHours = $credits * 2;
    $assignmentHours = $assignments * 1.5;
    $examHours = $exams * 4;
    if ($difficulty === 'hard' && $exams > 0) {
        $examHours += $exams;                  // hard courses: +1 hour per exam
    }
    $projectHours = $hasProject ? 4 : 0;
    $subtotal = $courseHours + $assignmentHours + $examHours + $projectHours;

    switch ($difficulty) {
        case 'easy':
            $factor = 0.9;
            break;
        case 'medium':
            $factor = 1.0;
            break;
        default:
            $factor = 1.2;
    }
    $total = $subtotal * $factor;
    $perDay = $total / $days;

    if ($total > $available) {
        $color = 'danger';
        $result = 'Overloaded week';
        $advice = 'You need ' . number_format($total - $available, 1) . ' more hours than you have.';
    } elseif ($total >= 0.8 * $available) {
        $color = 'warning';
        $result = 'Busy but possible';
        $advice = 'You have ' . number_format($available - $total, 1) . ' free hours left. Plan your days carefully.';
    } else {
        $color = 'success';
        $result = 'Light week';
        $advice = 'You have ' . number_format($available - $total, 1) . ' free hours left.';
    }

    // ---- INSERT the result
    $projectValue = $hasProject ? 1 : 0;
    $totalValue = round($total, 1);
    $perDayValue = round($perDay, 1);
    $c = (int) $credits; $a = (int) $assignments; $e = (int) $exams; $av = (int) $available; $d = (int) $days;
    $stmt = $conn->prepare('INSERT INTO study_plans (credits, assignments, exams, difficulty, available, study_days, has_project, total_hours, per_day, result)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('iiisiiidds', $c, $a, $e, $difficulty, $av, $d, $projectValue, $totalValue, $perDayValue, $result);
    $stmt->execute();
    $newId = $conn->insert_id;
    ?>
    <div class="alert alert-<?php echo $color; ?>" role="alert"><h2 class="h5"><?php echo h($result); ?></h2><p class="mb-0"><?php echo h($advice); ?></p></div>
    <div class="row g-4">
      <div class="col-lg-5">
        <table class="table table-bordered table-sm">
          <caption class="caption-top">Your calculation</caption>
          <tbody>
            <tr><th scope="row">Course hours (<?php echo $c; ?> x 2)</th><td class="text-end"><?php echo number_format($courseHours, 1); ?> h</td></tr>
            <tr><th scope="row">Assignment hours (<?php echo $a; ?> x 1.5)</th><td class="text-end"><?php echo number_format($assignmentHours, 1); ?> h</td></tr>
            <tr><th scope="row">Exam hours</th><td class="text-end"><?php echo number_format($examHours, 1); ?> h</td></tr>
            <tr><th scope="row">Project hours</th><td class="text-end"><?php echo number_format($projectHours, 1); ?> h</td></tr>
            <tr><th scope="row">Difficulty factor</th><td class="text-end">x <?php echo number_format($factor, 1); ?></td></tr>
            <tr class="table-primary"><th scope="row">Total study hours</th><td class="text-end"><strong><?php echo number_format($total, 1); ?> h</strong></td></tr>
            <tr><th scope="row">Hours per day (<?php echo $d; ?> days)</th><td class="text-end"><?php echo number_format($perDay, 1); ?> h</td></tr>
          </tbody>
        </table>
      </div>
      <div class="col-lg-7">
        <?php $history = $conn->query('SELECT * FROM study_plans ORDER BY created_at DESC, id DESC LIMIT 5'); ?>
        <table class="table table-bordered table-striped table-sm">
          <caption class="caption-top">Last five calculations in the database</caption>
          <thead class="table-primary"><tr><th scope="col">Date</th><th scope="col">Credits</th><th scope="col">Total</th><th scope="col">Available</th><th scope="col">Result</th></tr></thead>
          <tbody>
          <?php while ($row = $history->fetch_assoc()) { ?>
            <tr<?php echo ((int) $row['id'] === $newId) ? ' class="table-success"' : ''; ?>>
              <td><?php echo h(niceDate($row['created_at'])); ?></td>
              <td class="text-end"><?php echo (int) $row['credits']; ?></td>
              <td class="text-end"><?php echo h($row['total_hours']); ?> h</td>
              <td class="text-end"><?php echo (int) $row['available']; ?> h</td>
              <td><?php echo h($row['result']); ?></td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
    <a class="btn btn-outline-primary" href="../pages/calculate.html">&#8592; Back to the calculator</a>
    <?php
}
pageBottom();
