<?php
/* =====================================================================
   add_task.php  –  INSERT operation for the tasks table
   Receives the "addTaskForm" (dashboard modal, "Save to database")
   and the add form on manage_tasks.php (method POST).
   1. Read the fields and check them again on the server.
   2. INSERT INTO tasks with a prepared statement.
   3. Show the new task and the full task list (SELECT).
   ===================================================================== */
require 'db.php';
require 'layout.php';
require 'tasks_lib.php';

$title = field('task_title');
$course = field('task_workspace');
$type = field('task_type', 'assignment');
$date = field('task_due_date');
$time = field('task_due_time', '23:59');
if ($time === '') {
    $time = '23:59';
}
$priority = field('task_priority', 'Medium');
$notes = field('task_notes');
$reminders = listField('task_reminder', ['24h', '2h', 'email']);

$errors = checkTask($conn, $title, $course, $type, $date, $time, $priority);
if (strlen($notes) > 500) {
    $errors[] = 'The notes can have at most 500 characters.';
}

// where the "Go back" button goes: the page that sent the form
$back = (field('from_page') === 'manage') ? 'manage_tasks.php' : '../index.html';

pageTop('Add a task', 'The task is saved in the tasks table of the MySQL database.');

if (count($errors) > 0) {
    showErrors($errors, $back);
} else {
    $workspace = workspaceOf($course);
    $notesValue = ($notes === '') ? null : $notes;
    $remindersValue = (count($reminders) === 0) ? null : implode(',', $reminders);

    // ---- INSERT (the ? are filled by bind_param, so the input cannot change the SQL)
    $stmt = $conn->prepare('INSERT INTO tasks (title, course, workspace, task_type, due_date, due_time, priority, status, notes, reminders)
                            VALUES (?, ?, ?, ?, ?, ?, ?, \'Not completed\', ?, ?)');
    $stmt->bind_param('sssssssss', $title, $course, $workspace, $type, $date, $time, $priority, $notesValue, $remindersValue);
    $stmt->execute();
    $newId = $conn->insert_id;
    ?>
    <div class="alert alert-success" role="alert">The task <strong><?php echo h($title); ?></strong> was saved in the database (id <?php echo $newId; ?>).</div>

    <div class="row g-4">
      <div class="col-lg-4">
        <table class="table table-bordered table-sm">
          <caption class="caption-top">The new task</caption>
          <tbody>
            <tr><th scope="row">Title</th><td><?php echo h($title); ?></td></tr>
            <tr><th scope="row">Course / category</th><td><?php echo h($course); ?></td></tr>
            <tr><th scope="row">Workspace</th><td><?php echo h($workspace); ?></td></tr>
            <tr><th scope="row">Type</th><td><?php echo h($TASK_TYPES[$type]); ?></td></tr>
            <tr><th scope="row">Due</th><td><?php echo h(niceDate($date) . ', ' . niceTime($time)); ?></td></tr>
            <tr><th scope="row">Priority</th><td><?php echo priorityBadge($priority); ?></td></tr>
            <tr><th scope="row">Reminders</th><td><?php echo h($remindersValue ?? 'None'); ?></td></tr>
            <tr><th scope="row">Notes</th><td><?php echo h($notes === '' ? '–' : $notes); ?></td></tr>
          </tbody>
        </table>
        <a class="btn btn-outline-primary" href="<?php echo h($back); ?>">&#8592; Back</a>
        <a class="btn btn-outline-secondary" href="manage_tasks.php">Manage tasks</a>
      </div>
      <div class="col-lg-8">
        <h2 class="h5">All tasks in the database (nearest due date first)</h2>
        <?php showTaskTable($conn->query('SELECT * FROM tasks ORDER BY due_date, due_time'), false, $newId); ?>
      </div>
    </div>
    <?php
}
pageBottom();
