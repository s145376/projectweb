<?php
/* =====================================================================
   tasks_lib.php  –  Functions shared by the task pages
   (add_task.php, search_tasks.php, manage_tasks.php, update_task.php,
    delete_task.php)
   ===================================================================== */

// The categories of the "General" workspace (they are not courses)
$GENERAL_CATEGORIES = ['Personal', 'Religious', 'Wellness', 'Club activity'];
$TASK_TYPES = ['assignment' => 'Assignment', 'exam' => 'Exam / Quiz', 'project' => 'Project', 'personal' => 'Personal task'];
$PRIORITIES = ['High', 'Medium', 'Low'];

// courseNames(): the names of the courses in the database (for the select boxes)
function courseNames($conn)
{
    $names = [];
    $result = $conn->query('SELECT DISTINCT name FROM courses ORDER BY name');
    while ($row = $result->fetch_assoc()) {
        $names[] = $row['name'];
    }
    return $names;
}

// courseOptions(): <option> elements with two groups: General and Academic
function courseOptions($conn, $selected)
{
    global $GENERAL_CATEGORIES;
    $html = '<optgroup label="General">';
    foreach ($GENERAL_CATEGORIES as $name) {
        $html .= '<option value="' . h($name) . '"' . ($name === $selected ? ' selected="selected"' : '') . '>' . h($name) . '</option>';
    }
    $html .= '</optgroup><optgroup label="Academic">';
    foreach (courseNames($conn) as $name) {
        $html .= '<option value="' . h($name) . '"' . ($name === $selected ? ' selected="selected"' : '') . '>' . h($name) . '</option>';
    }
    return $html . '</optgroup>';
}

// workspaceOf(): "General" for a general category, "Academic" for a course
function workspaceOf($course)
{
    global $GENERAL_CATEGORIES;
    return in_array($course, $GENERAL_CATEGORIES) ? 'General' : 'Academic';
}

// checkTask(): server-side validation of the task fields. Returns a list of errors.
function checkTask($conn, $title, $course, $type, $date, $time, $priority)
{
    global $GENERAL_CATEGORIES, $TASK_TYPES, $PRIORITIES;
    $errors = [];
    if ($title === '') {
        $errors[] = 'Please enter a task title.';
    } elseif (strlen($title) < 2 || strlen($title) > 150) {
        $errors[] = 'The title must have 2 to 150 characters.';
    }
    if (!in_array($course, $GENERAL_CATEGORIES) && !in_array($course, courseNames($conn))) {
        $errors[] = 'Please choose a course or a category from the list.';
    }
    if (!isset($TASK_TYPES[$type])) {
        $errors[] = 'Please choose the task type.';
    }
    if (!isDate($date)) {
        $errors[] = 'Please choose a correct due date.';
    } elseif ($date < '2020-01-01' || $date > '2035-12-31') {
        $errors[] = 'The due date must be between 2020 and 2035.';
    }
    if (!isTime(substr($time, 0, 5))) {
        $errors[] = 'Please choose a correct due time.';
    }
    if (!in_array($priority, $PRIORITIES)) {
        $errors[] = 'Please choose High, Medium or Low priority.';
    }
    return $errors;
}

// findTask(): SELECT one task by its id (null if it does not exist)
function findTask($conn, $id)
{
    $stmt = $conn->prepare('SELECT * FROM tasks WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// showTaskTable(): write an XHTML table for the rows of a SELECT result.
//   $result      = mysqli result
//   $withActions = true -> add "Edit" and "Delete" buttons
//   $markId      = id of a row to show in green (just added / changed), or 0
function showTaskTable($result, $withActions = false, $markId = 0)
{
    if ($result->num_rows === 0) {
        echo '<div class="alert alert-warning" role="alert">No tasks found.</div>';
        return;
    }
    echo '<div class="table-responsive"><table class="table table-bordered table-striped table-hover align-middle">';
    echo '<caption>' . $result->num_rows . ' task(s)</caption>';
    echo '<thead class="table-primary"><tr><th scope="col">#</th><th scope="col">Priority</th><th scope="col">Status</th>'
        . '<th scope="col">Task</th><th scope="col">Course / Category</th><th scope="col">Due date</th><th scope="col">Time</th>';
    if ($withActions) {
        echo '<th scope="col">Actions</th>';
    }
    echo '</tr></thead><tbody>';

    while ($row = $result->fetch_assoc()) {
        $done = ($row['status'] === 'Completed');
        echo '<tr' . ((int) $row['id'] === $markId ? ' class="table-success"' : '') . '>';
        echo '<td>' . (int) $row['id'] . '</td>';
        echo '<td>' . priorityBadge($row['priority']) . '</td>';
        echo '<td>' . ($done ? '<span class="badge text-bg-success">Completed</span>' : '<span class="badge text-bg-light border">Not completed</span>') . '</td>';
        echo '<td' . ($done ? ' class="text-decoration-line-through text-muted"' : '') . '>' . h($row['title']) . '</td>';
        echo '<td>' . h($row['course']) . ' <span class="small text-muted">(' . h($row['workspace']) . ')</span></td>';
        echo '<td class="text-nowrap">' . h(niceDate($row['due_date'])) . '</td>';
        echo '<td class="text-nowrap">' . h(niceTime($row['due_time'])) . '</td>';
        if ($withActions) {
            echo '<td class="text-nowrap"><a class="btn btn-sm btn-outline-primary me-1" href="update_task.php?id=' . (int) $row['id'] . '">Edit</a>'
                . '<a class="btn btn-sm btn-outline-danger" href="delete_task.php?id=' . (int) $row['id'] . '">Delete</a></td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
