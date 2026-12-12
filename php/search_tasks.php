<?php
/* =====================================================================
   search_tasks.php  –  SEARCH page (SELECT query with criteria)
   The search form of the dashboard (index.html) is sent here, and this
   page has its own, bigger search form. The results are shown on the
   SAME page under the form, in an XHTML table.

   Criteria (all optional, they are joined with AND):
     search_text      – words in the title, the course or the notes (LIKE)
     search_course    – one course or category
     search_status    – Completed / Not completed
     search_workspace – Academic / General
     search_priority  – High / Medium / Low
     search_timeframe – today, 7, 15 or 30 days from the demo "today"
     search_from / search_to – a date range
   ===================================================================== */
require 'db.php';
require 'layout.php';
require 'tasks_lib.php';

$DEMO_TODAY = '2026-10-21';     // the same "today" as the dashboard (js/index.js)

// ---- read the criteria; values that are not in the lists become "all"
$text = field('search_text');
$course = field('search_course', 'all');
$status = field('search_status', 'all');
$workspace = field('search_workspace', 'all');
$priority = field('search_priority', 'all');
$timeframe = field('search_timeframe', 'all');
$from = field('search_from');
$to = field('search_to');

if (!in_array($status, ['Completed', 'Not completed'])) { $status = 'all'; }
if (!in_array($workspace, ['Academic', 'General'])) { $workspace = 'all'; }
if (!in_array($priority, $PRIORITIES)) { $priority = 'all'; }
if (!in_array($timeframe, ['today', '7', '15', '30'])) { $timeframe = 'all'; }
if ($from !== '' && !isDate($from)) { $from = ''; }
if ($to !== '' && !isDate($to)) { $to = ''; }
$text = substr($text, 0, 60);

$message = '';
if ($from !== '' && $to !== '' && $to < $from) {
    $message = 'The "to" date was before the "from" date, so the two dates were swapped.';
    $temp = $from;
    $from = $to;
    $to = $temp;
}

// ---- build the WHERE part step by step. Every value goes into $params,
//      and "?" is written in the SQL (prepared statement).
$where = [];
$params = [];
$types = '';

if ($text !== '') {
    $where[] = '(title LIKE ? OR course LIKE ? OR notes LIKE ?)';
    $like = '%' . $text . '%';
    array_push($params, $like, $like, $like);
    $types .= 'sss';
}
if ($course !== 'all' && $course !== '') {
    $where[] = 'course = ?';
    $params[] = $course;
    $types .= 's';
}
if ($status !== 'all') {
    $where[] = 'status = ?';
    $params[] = $status;
    $types .= 's';
}
if ($workspace !== 'all') {
    $where[] = 'workspace = ?';
    $params[] = $workspace;
    $types .= 's';
}
if ($priority !== 'all') {
    $where[] = 'priority = ?';
    $params[] = $priority;
    $types .= 's';
}
if ($timeframe !== 'all') {
    // from the demo today until today + N days
    $days = ($timeframe === 'today') ? 0 : (int) $timeframe;
    $limit = date('Y-m-d', strtotime($DEMO_TODAY . ' +' . $days . ' days'));
    $where[] = 'due_date BETWEEN ? AND ?';
    array_push($params, $DEMO_TODAY, $limit);
    $types .= 'ss';
}
if ($from !== '') {
    $where[] = 'due_date >= ?';
    $params[] = $from;
    $types .= 's';
}
if ($to !== '') {
    $where[] = 'due_date <= ?';
    $params[] = $to;
    $types .= 's';
}

$sql = 'SELECT * FROM tasks';
if (count($where) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY due_date, due_time';

$stmt = $conn->prepare($sql);
if (count($params) > 0) {
    $stmt->bind_param($types, ...$params);     // ... spreads the array into separate values
}
$stmt->execute();
$result = $stmt->get_result();

// small helper: ' selected="selected"' when two values are equal
function sel($a, $b)
{
    return ($a === $b) ? ' selected="selected"' : '';
}

pageTop('Search tasks', 'Find tasks in the database by text, course, status, priority and date.');
?>
    <div class="card shadow-sm mb-4"><div class="card-body">
      <form class="row g-3 align-items-end" action="search_tasks.php" method="get">
        <div class="col-md-4">
          <label for="search_text" class="form-label">Text</label>
          <input type="text" class="form-control" id="search_text" name="search_text" maxlength="60" value="<?php echo h($text); ?>" placeholder="e.g. quiz, lab, project" />
        </div>
        <div class="col-md-4">
          <label for="search_course" class="form-label">Course / category</label>
          <select class="form-select" id="search_course" name="search_course">
            <option value="all">All</option>
            <?php echo courseOptions($conn, $course); ?>
          </select>
        </div>
        <div class="col-md-4">
          <label for="search_priority" class="form-label">Priority</label>
          <select class="form-select" id="search_priority" name="search_priority">
            <option value="all">All</option>
            <?php foreach ($PRIORITIES as $p) { echo '<option value="' . $p . '"' . sel($p, $priority) . '>' . $p . '</option>'; } ?>
          </select>
        </div>
        <div class="col-md-3">
          <label for="search_status" class="form-label">Status</label>
          <select class="form-select" id="search_status" name="search_status">
            <option value="all">All tasks</option>
            <option value="Not completed"<?php echo sel('Not completed', $status); ?>>Not completed</option>
            <option value="Completed"<?php echo sel('Completed', $status); ?>>Completed</option>
          </select>
        </div>
        <div class="col-md-3">
          <label for="search_workspace" class="form-label">Workspace</label>
          <select class="form-select" id="search_workspace" name="search_workspace">
            <option value="all">All workspaces</option>
            <option value="General"<?php echo sel('General', $workspace); ?>>General / Personal</option>
            <option value="Academic"<?php echo sel('Academic', $workspace); ?>>Academic</option>
          </select>
        </div>
        <div class="col-md-3">
          <label for="search_from" class="form-label">Due from</label>
          <input type="date" class="form-control" id="search_from" name="search_from" value="<?php echo h($from); ?>" />
        </div>
        <div class="col-md-3">
          <label for="search_to" class="form-label">Due until</label>
          <input type="date" class="form-control" id="search_to" name="search_to" value="<?php echo h($to); ?>" />
        </div>
        <div class="col-12">
          <div class="form-label">Timeframe (from the demo today, 21 Oct 2026)</div>
          <?php
          $frames = ['all' => 'All', 'today' => 'Today', '7' => 'Next 7 days', '15' => 'Next 15 days', '30' => 'Next 30 days'];
          foreach ($frames as $value => $label) {
              $checked = ($value === $timeframe) ? ' checked="checked"' : '';
              echo '<div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="search_timeframe" id="tf_' . $value . '" value="' . $value . '"' . $checked . ' />'
                  . '<label class="form-check-label" for="tf_' . $value . '">' . $label . '</label></div>';
          }
          ?>
        </div>
        <div class="col-12 d-flex gap-2">
          <button type="submit" class="btn btn-primary">Search</button>
          <a class="btn btn-outline-secondary" href="search_tasks.php">Clear</a>
        </div>
      </form>
    </div></div>

<?php if ($message !== '') { ?>
    <div class="alert alert-info" role="alert"><?php echo h($message); ?></div>
<?php } ?>
    <h2 class="h4">Results</h2>
    <p class="text-muted small">SQL: <code><?php echo h($sql); ?></code></p>
<?php showTaskTable($result, true); ?>
<?php
pageBottom();
