<?php
/* =====================================================================
   calendar_events.php  –  Events from the database for a day, a week
   or a month. Receives the "calendarViewForm" of pages/calendar.html
   (cal_view, cal_month, cal_week) with method GET.
   1. Work out the first and the last day of the chosen period.
   2. SELECT the events that touch that period.
   3. Show them in a table, and count them per type (GROUP BY).
   ===================================================================== */
require 'db.php';
require 'layout.php';

$DEMO_TODAY = '2026-10-21';
$typeColors = ['assignment' => 'primary', 'exam' => 'danger', 'project' => 'dark', 'personal' => 'success', 'period' => 'warning'];

$view = field('cal_view', 'month');
$month = field('cal_month', '2026-10');      // "YYYY-MM"
$week = field('cal_week', '2026-W43');       // "YYYY-Www"
$day = field('cal_day');                     // "YYYY-MM-DD" (Previous / Next day links)

// ---- check the values; use the defaults if they are wrong
$errors = [];
if (!in_array($view, ['day', 'week', 'month'])) {
    $errors[] = 'Unknown view, the month view is shown.';
    $view = 'month';
}
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
    $errors[] = 'The month was not correct, October 2026 is shown.';
    $month = '2026-10';
}
if (!preg_match('/^(\d{4})-W(0[1-9]|[1-4]\d|5[0-3])$/', $week, $parts)) {
    $errors[] = 'The week was not correct, week 43 of 2026 is shown.';
    $week = '2026-W43';
    $parts = ['', '2026', '43'];
}

// ---- 1. first and last day of the period
if ($view === 'month') {
    $first = $month . '-01';
    $last = date('Y-m-t', strtotime($first));            // t = number of days in the month
    $title = date('F Y', strtotime($first));
} elseif ($view === 'week') {
    $monday = new DateTime();
    $monday->setISODate((int) $parts[1], (int) $parts[2]); // Monday of the ISO week
    $monday->modify('-1 day');                            // our weeks start on Sunday
    $first = $monday->format('Y-m-d');
    $last = date('Y-m-d', strtotime($first . ' +6 days'));
    $title = 'Week of ' . date('j F Y', strtotime($first));
} else {
    if ($day === '' || !isDate($day)) {
        // today if it is in the chosen month, otherwise the 1st day of the month
        $day = (substr($DEMO_TODAY, 0, 7) === $month) ? $DEMO_TODAY : $month . '-01';
    }
    $first = $day;
    $last = $day;
    $title = date('l j F Y', strtotime($day));
}

// ---- 2. SELECT: an event touches the period if it starts before the end
//         of the period and ends after the start of the period
$stmt = $conn->prepare('SELECT * FROM events WHERE start_date <= ? AND end_date >= ? ORDER BY start_date, title');
$stmt->bind_param('ss', $last, $first);
$stmt->execute();
$events = $stmt->get_result();

// ---- 3. count per type with GROUP BY
$stmt2 = $conn->prepare('SELECT type, COUNT(*) AS total FROM events WHERE start_date <= ? AND end_date >= ? GROUP BY type ORDER BY total DESC');
$stmt2->bind_param('ss', $last, $first);
$stmt2->execute();
$counts = $stmt2->get_result();

pageTop('Calendar events', 'Events from the events table of the database.');

foreach ($errors as $e) {
    echo '<div class="alert alert-info">' . h($e) . '</div>';
}
?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
      <h2 class="h3 mb-0"><?php echo h($title); ?></h2>
      <div class="btn-group" role="group" aria-label="Choose a view">
        <a class="btn btn-outline-primary<?php echo $view === 'day' ? ' active' : ''; ?>" href="calendar_events.php?cal_view=day&amp;cal_month=<?php echo h($month); ?>&amp;cal_week=<?php echo h($week); ?>">Day</a>
        <a class="btn btn-outline-primary<?php echo $view === 'week' ? ' active' : ''; ?>" href="calendar_events.php?cal_view=week&amp;cal_month=<?php echo h($month); ?>&amp;cal_week=<?php echo h($week); ?>">Week</a>
        <a class="btn btn-outline-primary<?php echo $view === 'month' ? ' active' : ''; ?>" href="calendar_events.php?cal_view=month&amp;cal_month=<?php echo h($month); ?>&amp;cal_week=<?php echo h($week); ?>">Month</a>
      </div>
    </div>
<?php if ($view === 'day') {
    $prev = date('Y-m-d', strtotime($day . ' -1 day'));
    $next = date('Y-m-d', strtotime($day . ' +1 day'));
    ?>
    <div class="d-flex gap-2 mb-3">
      <a class="btn btn-outline-primary btn-sm" href="calendar_events.php?cal_view=day&amp;cal_month=<?php echo substr($prev, 0, 7); ?>&amp;cal_day=<?php echo $prev; ?>">&#8592; Previous day</a>
      <a class="btn btn-outline-primary btn-sm" href="calendar_events.php?cal_view=day&amp;cal_month=<?php echo substr($next, 0, 7); ?>&amp;cal_day=<?php echo $next; ?>">Next day &#8594;</a>
    </div>
<?php } ?>
    <div class="row g-4">
      <div class="col-lg-8">
<?php if ($events->num_rows === 0) { ?>
        <div class="alert alert-secondary">No events from <?php echo h(niceDate($first)); ?> to <?php echo h(niceDate($last)); ?>.</div>
<?php } else { ?>
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <caption><?php echo $events->num_rows; ?> event(s) from <?php echo h(niceDate($first)); ?> to <?php echo h(niceDate($last)); ?></caption>
            <thead class="table-primary"><tr><th scope="col">Date</th><th scope="col">Event</th><th scope="col">Type</th><th scope="col">Days</th></tr></thead>
            <tbody>
            <?php while ($row = $events->fetch_assoc()) {
                $days = (strtotime($row['end_date']) - strtotime($row['start_date'])) / 86400 + 1;
                $date = niceDate($row['start_date']);
                if ($days > 1) {
                    $date .= ' – ' . niceDate($row['end_date']);
                }
                $today = ($row['start_date'] <= $DEMO_TODAY && $row['end_date'] >= $DEMO_TODAY) ? ' class="table-info"' : '';
                ?>
              <tr<?php echo $today; ?>>
                <td><?php echo h($date); ?></td>
                <td><?php echo h($row['title']); ?></td>
                <td><span class="badge text-bg-<?php echo $typeColors[$row['type']]; ?>"><?php echo h($row['type']); ?></span></td>
                <td class="text-end"><?php echo $days; ?></td>
              </tr>
            <?php } ?>
            </tbody>
          </table>
        </div>
<?php } ?>
      </div>
      <div class="col-lg-4">
        <table class="table table-bordered table-sm">
          <caption class="caption-top">Events per type (GROUP BY)</caption>
          <thead class="table-light"><tr><th scope="col">Type</th><th scope="col">Number</th></tr></thead>
          <tbody>
          <?php while ($c = $counts->fetch_assoc()) { ?>
            <tr><td><span class="badge text-bg-<?php echo $typeColors[$c['type']]; ?>"><?php echo h($c['type']); ?></span></td><td class="text-end"><?php echo (int) $c['total']; ?></td></tr>
          <?php } ?>
          </tbody>
        </table>
        <a class="btn btn-outline-primary" href="../pages/calendar.html">&#8592; Back to the calendar</a>
      </div>
    </div>
<?php
pageBottom();
