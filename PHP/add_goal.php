<?php
/* =====================================================================
   add_goal.php  –  INSERT a new goal (form "goalForm" in pages/goals.html)
   and show all goals of the database with a progress bar.
   ===================================================================== */
require 'db.php';
require 'layout.php';

$types = ['semester' => 'Semester goal', 'weekly' => 'Weekly goal', 'habit' => 'Daily habit'];
$categories = ['academic' => 'Academic', 'religious' => 'Religious', 'wellness' => 'Wellness', 'personal' => 'Personal'];
$units = ['hours' => 'hours', 'tasks' => 'tasks', 'pages' => 'pages', 'gpa' => 'GPA points', 'juz' => 'juz', 'times' => 'times'];

$title = field('goal_title');
$type = field('goal_type');
$category = field('goal_category');
$target = field('goal_target');
$unit = field('goal_unit');
$deadline = field('goal_deadline');
$importance = field('goal_importance', '3');
$reason = field('goal_reason');
$showDashboard = field('goal_show_dashboard') === 'yes' ? 1 : 0;
$weeklyReview = field('goal_weekly_review') === 'yes' ? 1 : 0;

// ---- server-side validation
$errors = [];
if ($title === '' || strlen($title) > 100) {
    $errors[] = 'Please enter a goal title (at most 100 characters).';
}
if (!isset($types[$type])) {
    $errors[] = 'Please choose the goal type.';
}
if (!isset($categories[$category])) {
    $errors[] = 'Please choose a category.';
}
if (!is_numeric($target) || $target <= 0 || $target > 1000) {
    $errors[] = 'The target must be a number bigger than 0 (at most 1000).';
}
if (!isset($units[$unit])) {
    $errors[] = 'Please choose a unit.';
}
if ($unit === 'gpa' && is_numeric($target) && $target > 4) {
    $errors[] = 'A GPA target cannot be more than 4.0.';
}
if ($deadline !== '' && !isDate($deadline)) {
    $errors[] = 'Please choose a correct deadline.';
}
if (!ctype_digit((string) $importance) || $importance < 1 || $importance > 5) {
    $errors[] = 'The importance must be from 1 to 5.';
}
if (strlen($reason) > 300) {
    $errors[] = 'The reason can have at most 300 characters.';
}

pageTop('New goal', 'Goals are saved in the goals table of the database.');

if (count($errors) > 0) {
    showErrors($errors, '../pages/goals.html');
} else {
    $deadlineValue = ($deadline === '') ? null : $deadline;
    $reasonValue = ($reason === '') ? null : $reason;
    $targetValue = (float) $target;
    $importanceValue = (int) $importance;
    $stmt = $conn->prepare('INSERT INTO goals (title, goal_type, category, target, unit, deadline, importance, reason, show_dashboard, weekly_review)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssdssisii', $title, $type, $category, $targetValue, $unit, $deadlineValue, $importanceValue, $reasonValue, $showDashboard, $weeklyReview);
    $stmt->execute();
    $newId = $conn->insert_id;

    echo '<div class="alert alert-success" role="alert">Your goal <strong>' . h($title) . '</strong> was saved. Good luck!</div>';

    // ---- SELECT all goals: semester goals first, then weekly, then habits
    $result = $conn->query("SELECT * FROM goals ORDER BY FIELD(goal_type, 'semester', 'weekly', 'habit'), importance DESC");
    ?>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <caption><?php echo $result->num_rows; ?> goals in the database. The new goal is green.</caption>
        <thead class="table-primary"><tr><th scope="col">Type</th><th scope="col">Goal</th><th scope="col">Category</th><th scope="col">Importance</th><th scope="col">Deadline</th><th scope="col">Progress</th></tr></thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()) {
            $percent = min(100, round($row['current_value'] * 100 / $row['target']));
            $class = ((int) $row['id'] === $newId) ? ' class="table-success"' : '';
            ?>
          <tr<?php echo $class; ?>>
            <td><?php echo h($types[$row['goal_type']]); ?></td>
            <td><?php echo h($row['title']); ?></td>
            <td><?php echo h($categories[$row['category']]); ?></td>
            <td><?php echo str_repeat('&#9733;', (int) $row['importance']); ?></td>
            <td><?php echo $row['deadline'] === null ? '–' : h(niceDate($row['deadline'])); ?></td>
            <td><progress class="w-100" value="<?php echo $percent; ?>" max="100"><?php echo $percent; ?>%</progress>
                <span class="small"><?php echo h((0 + $row['current_value']) . ' / ' . (0 + $row['target']) . ' ' . $units[$row['unit']]); ?> (<?php echo $percent; ?>%)</span></td>
          </tr>
        <?php } ?>
        </tbody>
      </table>
    </div>
    <a class="btn btn-outline-primary" href="../pages/goals.html">&#8592; Back to Goals</a>
    <?php
}
pageBottom();
