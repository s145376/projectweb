<?php
/* =====================================================================
   update_task.php  –  UPDATE operation for the tasks table
   GET  update_task.php?id=5  -> show the form filled with task 5
   POST (the form)            -> check the values, run UPDATE, show the result
   ===================================================================== */
require 'db.php';
require 'layout.php';
require 'tasks_lib.php';

$id = (int) field('id', 0);
$task = findTask($conn, $id);               // SELECT the task

pageTop('Edit a task', 'Change a task and save it in the database.');

if ($task === null) {
    // the id does not exist (maybe it was deleted)
    showErrors(['There is no task with the number ' . $id . '.'], 'manage_tasks.php');

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ---- the form was sent: read and check the values
    $title = field('task_title');
    $course = field('task_workspace');
    $type = field('task_type');
    $date = field('task_due_date');
    $time = field('task_due_time');
    $priority = field('task_priority');
    $status = field('task_status');
    $notes = field('task_notes');

    $errors = checkTask($conn, $title, $course, $type, $date, $time, $priority);
    if (!in_array($status, ['Completed', 'Not completed'])) {
        $errors[] = 'Please choose the status.';
    }
    if (strlen($notes) > 500) {
        $errors[] = 'The notes can have at most 500 characters.';
    }

    if (count($errors) > 0) {
        showErrors($errors, 'update_task.php?id=' . $id);
    } else {
        // ---- UPDATE ... SET ... WHERE id = ?
        $workspace = workspaceOf($course);
        $notesValue = ($notes === '') ? null : $notes;
        $stmt = $conn->prepare('UPDATE tasks SET title = ?, course = ?, workspace = ?, task_type = ?, due_date = ?,
                                due_time = ?, priority = ?, status = ?, notes = ? WHERE id = ?');
        $stmt->bind_param('sssssssssi', $title, $course, $workspace, $type, $date, $time, $priority, $status, $notesValue, $id);
        $stmt->execute();
        $changed = $stmt->affected_rows;     // 0 if nothing was different

        $after = findTask($conn, $id);       // read the row again to show the new values
        echo '<div class="alert alert-success" role="alert">'
            . ($changed > 0 ? 'The task was updated.' : 'Nothing was changed (the values were the same).') . '</div>';
        ?>
        <table class="table table-bordered w-auto">
          <caption class="caption-top">Task <?php echo $id; ?> before and after the update</caption>
          <thead class="table-primary"><tr><th scope="col">Field</th><th scope="col">Before</th><th scope="col">After</th></tr></thead>
          <tbody>
          <?php
          $fields = ['title' => 'Title', 'course' => 'Course / category', 'task_type' => 'Type', 'due_date' => 'Due date',
                     'due_time' => 'Due time', 'priority' => 'Priority', 'status' => 'Status', 'notes' => 'Notes'];
          foreach ($fields as $key => $label) {
              $old = (string) $task[$key];
              $new = (string) $after[$key];
              // a changed value is shown in yellow
              $class = ($old !== $new) ? ' class="table-warning"' : '';
              echo '<tr' . $class . '><th scope="row">' . $label . '</th><td>' . h($old) . '</td><td>' . h($new) . '</td></tr>';
          }
          ?>
          </tbody>
        </table>
        <a class="btn btn-outline-primary" href="manage_tasks.php">&#8592; Back to all tasks</a>
        <a class="btn btn-outline-secondary" href="update_task.php?id=<?php echo $id; ?>">Edit again</a>
        <?php
    }

} else {
    // ---- GET: show the form with the current values of the task
    $formAction = 'update_task.php';
    $buttonText = 'Save changes';
    $showStatus = true;
    echo '<div class="card shadow-sm"><div class="card-body"><h2 class="h5">Task number ' . $id . '</h2>';
    include 'task_form.php';
    echo '</div></div>';
}
pageBottom();
