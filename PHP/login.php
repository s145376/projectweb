<?php
/* =====================================================================
   login.php  –  Log in (form "loginForm" in pages/login.html, POST)
   1. SELECT the user with this e-mail.
   2. password_verify() compares the typed password with the saved hash.
   3. Show a welcome page with the account and the user's open tasks.
   ===================================================================== */
require 'db.php';
require 'layout.php';
require 'users_lib.php';

$email = strtolower(field('login_email'));
$password = field('login_password');
$remember = field('remember_me') === 'yes';

$errors = [];
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid e-mail address.';
}
if ($password === '') {
    $errors[] = 'Please enter your password.';
}

$user = null;
if (count($errors) === 0) {
    $user = findUser($conn, $email);
    // the same message for "unknown e-mail" and "wrong password" (safer)
    if ($user === null || !password_verify($password, $user['password_hash'])) {
        $errors[] = 'The e-mail or the password is wrong. (All sample accounts use the password stm12345.)';
    }
}

pageTop('Log in', 'Your STM account.');

if (count($errors) > 0) {
    showErrors($errors, '../pages/login.html');
} else {
    ?>
    <div class="alert alert-success" role="alert">
      Welcome back, <strong><?php echo h($user['display_name']); ?></strong>! You are logged in<?php echo $remember ? ' and will stay logged in on this device' : ''; ?>.
    </div>
    <div class="row g-4">
      <div class="col-lg-5">
        <table class="table table-bordered">
          <caption class="caption-top">Your account</caption>
          <tbody>
            <tr><th scope="row">Display name</th><td><?php echo h($user['display_name']); ?></td></tr>
            <tr><th scope="row">E-mail</th><td><?php echo h($user['email']); ?></td></tr>
            <tr><th scope="row">University</th><td><?php echo h($UNIVERSITIES[$user['university']]); ?></td></tr>
            <tr><th scope="row">Study level</th><td><?php echo h($LEVELS[$user['study_level']]); ?></td></tr>
            <tr><th scope="row">Major</th><td><?php echo h($MAJORS[$user['major']]); ?></td></tr>
            <tr><th scope="row">Member since</th><td><?php echo h(niceDate($user['created_at'])); ?></td></tr>
          </tbody>
        </table>
        <a class="btn btn-primary" href="../pages/profile.html">Edit profile</a>
        <a class="btn btn-outline-primary" href="../index.html">Go to the dashboard</a>
      </div>
      <div class="col-lg-7">
        <h2 class="h5">Your next open tasks</h2>
        <?php
        // SELECT the 5 nearest tasks that are not completed
        $result = $conn->query("SELECT title, course, due_date, priority FROM tasks WHERE status = 'Not completed' ORDER BY due_date LIMIT 5");
        echo '<ol class="list-group list-group-numbered">';
        while ($row = $result->fetch_assoc()) {
            echo '<li class="list-group-item d-flex justify-content-between align-items-start"><span class="ms-2 me-auto">'
                . h($row['title']) . ' <span class="small text-muted">– ' . h($row['course']) . ', ' . h(niceDate($row['due_date'])) . '</span></span>'
                . priorityBadge($row['priority']) . '</li>';
        }
        echo '</ol>';
        ?>
      </div>
    </div>
    <?php
}
pageBottom();
