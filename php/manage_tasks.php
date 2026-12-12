<?php
/* =====================================================================
   manage_tasks.php  –  One page to work with the tasks table:
     - a form to ADD a task      -> add_task.php    (INSERT)
     - an Edit button per task   -> update_task.php (UPDATE)
     - a Delete button per task  -> delete_task.php (DELETE)
   The table is read from the database with a SELECT query.
   ===================================================================== */
require 'db.php';
require 'layout.php';
require 'tasks_lib.php';

// empty values for the add form
$task = ['title' => '', 'course' => 'Web Computing', 'task_type' => 'assignment',
         'due_date' => '2026-12-07', 'due_time' => '23:59', 'priority' => 'Medium',
         'status' => 'Not completed', 'notes' => ''];
$formAction = 'add_task.php';
$buttonText = 'Add task to database';
$showStatus = false;

// message after an update or a delete (sent back in the address, e.g. ?done=deleted)
$done = field('done');

pageTop('Manage tasks', 'Add, edit and delete the tasks that are stored in MySQL.');
?>
<?php if ($done === 'deleted') { ?>
    <div class="alert alert-success" role="alert">The task was deleted from the database.</div>
<?php } ?>
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="card shadow-sm"><div class="card-body">
          <h2 class="h5">Add a new task</h2>
          <?php include 'task_form.php'; ?>
        </div></div>
      </div>
      <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h2 class="h5 mb-0">All tasks</h2>
          <a class="btn btn-sm btn-outline-primary" href="search_tasks.php">Search</a>
        </div>
        <?php showTaskTable($conn->query('SELECT * FROM tasks ORDER BY due_date, due_time'), true); ?>
      </div>
    </div>
<?php
pageBottom();
