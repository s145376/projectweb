<?php
/* =====================================================================
   delete_task.php  –  DELETE operation for the tasks table
   GET  delete_task.php?id=5  -> show the task and ask "Are you sure?"
   POST (button "Yes, delete") -> DELETE FROM tasks WHERE id = ?
   After the delete the user goes back to manage_tasks.php.
   ===================================================================== */
require 'db.php';
require 'layout.php';
require 'tasks_lib.php';

$id = (int) field('id', 0);
$task = findTask($conn, $id);

if ($task !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // ---- the user confirmed: delete the row
    $stmt = $conn->prepare('DELETE FROM tasks WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    // go back to the list with a message (no page is written before header())
    header('Location: manage_tasks.php?done=deleted');
    exit;
}

pageTop('Delete a task', 'A deleted task is removed from the database for ever.');

if ($task === null) {
    showErrors(['There is no task with the number ' . $id . '. Maybe it was already deleted.'], 'manage_tasks.php');
} else {
    ?>
    <div class="alert alert-warning" role="alert"><strong>Are you sure?</strong> This task will be deleted from the database.</div>
    <table class="table table-bordered w-auto">
      <tbody>
        <tr><th scope="row">Number</th><td><?php echo $id; ?></td></tr>
        <tr><th scope="row">Title</th><td><?php echo h($task['title']); ?></td></tr>
        <tr><th scope="row">Course / category</th><td><?php echo h($task['course']); ?></td></tr>
        <tr><th scope="row">Due</th><td><?php echo h(niceDate($task['due_date']) . ', ' . niceTime($task['due_time'])); ?></td></tr>
        <tr><th scope="row">Priority</th><td><?php echo priorityBadge($task['priority']); ?></td></tr>
        <tr><th scope="row">Status</th><td><?php echo h($task['status']); ?></td></tr>
      </tbody>
    </table>
    <form action="delete_task.php" method="post" class="d-flex gap-2">
      <input type="hidden" name="id" value="<?php echo $id; ?>" />
      <button type="submit" class="btn btn-danger">Yes, delete</button>
      <a class="btn btn-outline-secondary" href="manage_tasks.php">No, keep it</a>
    </form>
    <?php
}
pageBottom();
