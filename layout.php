<?php
/* =====================================================================
   layout.php  –  The same top and bottom for every PHP page
     pageTop($title, $lead)  writes the <head>, the navbar and the blue header
     pageBottom()            writes the footer and the Bootstrap script
   The design is the same as the XHTML pages: Bootstrap 5.3.8 only.
   ===================================================================== */

function pageTop($title, $lead = '')
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo h($title); ?> | STM – Student Task Management</title>
  <link rel="icon" type="image/svg+xml" href="../images/favicon.svg" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom sticky-top">
    <div class="container">
      <a class="navbar-brand" href="../index.html"><img src="../images/logo.png" alt="STM logo" height="40" /></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="../index.html">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="../pages/calendar.html">Calendar</a></li>
          <li class="nav-item"><a class="nav-link" href="../pages/courses.html">Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="../pages/goals.html">Goals</a></li>
          <li class="nav-item"><a class="nav-link" href="../pages/profile.html">Profile</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Database</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="search_tasks.php">Search tasks</a></li>
              <li><a class="dropdown-item" href="manage_tasks.php">Manage tasks (add, edit, delete)</a></li>
              <li><a class="dropdown-item" href="courses.php">Courses (PHP class)</a></li>
              <li><a class="dropdown-item" href="calendar_events.php">Calendar events</a></li>
              <li><a class="dropdown-item" href="db_tables.php">All database tables</a></li>
            </ul>
          </li>
        </ul>
        <span class="badge rounded-pill text-bg-light border me-lg-3 mb-2 mb-lg-0">Fall 2026 Semester</span>
        <a class="btn btn-primary" href="../pages/login.html">Login / Sign Up</a>
      </div>
    </div>
  </nav>

  <header class="bg-primary text-white py-4">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
          <li class="breadcrumb-item"><a class="link-light" href="../index.html">Home</a></li>
          <li class="breadcrumb-item active text-white" aria-current="page"><?php echo h($title); ?></li>
        </ol>
      </nav>
      <h1 class="display-6 fw-bold"><?php echo h($title); ?></h1>
      <?php if ($lead !== '') { ?><p class="lead mb-0"><?php echo h($lead); ?></p><?php } ?>
    </div>
  </header>

  <main class="container my-4">
<?php
}

function pageBottom()
{
    ?>
  </main>
  <footer class="bg-dark text-white mt-5 py-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <img src="../images/logo.png" alt="STM logo" height="40" class="bg-white rounded p-1 mb-2" />
          <p class="small text-white-50 mb-0">Student Task Management – COMP3700 term project, Sultan Qaboos University.</p>
        </div>
        <div class="col-6 col-md-4">
          <h2 class="h6">Database pages</h2>
          <ul class="list-unstyled small mb-0">
            <li><a class="link-light" href="search_tasks.php">Search tasks</a></li>
            <li><a class="link-light" href="manage_tasks.php">Manage tasks</a></li>
            <li><a class="link-light" href="courses.php">Courses</a></li>
            <li><a class="link-light" href="db_tables.php">All tables</a></li>
          </ul>
        </div>
        <div class="col-6 col-md-4">
          <h2 class="h6">Contact</h2>
          <ul class="list-unstyled small mb-0">
            <li>s143052@student.squ.edu.om</li>
            <li>s145376@student.squ.edu.om</li>
            <li>Muscat, Oman</li>
          </ul>
        </div>
      </div>
      <hr class="border-secondary" />
      <p class="text-center small text-white-50 mb-0">&#169; 2026 STM – Student Task Management</p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
<?php
}
