<?php
/* =====================================================================
   signup.php  –  Create an account (form "signupForm" in pages/login.html)
   1. Check every field again on the server (the browser can be skipped).
   2. The e-mail must not be in the users table yet (SELECT).
   3. INSERT the new user. The password is saved as a hash, never as text.
   4. Show the new account in a table.
   ===================================================================== */
require 'db.php';
require 'layout.php';
require 'users_lib.php';

$name = field('signup_name');
$email = strtolower(field('signup_email'));
$password = field('signup_password');
$password2 = field('signup_password_confirm');
$university = field('signup_university');
$graduation = field('signup_graduation');
$level = field('signup_level');
$uses = listField('signup_use', array_keys($USES));
$terms = field('signup_terms');

// ---- server-side validation (the same rules as validateSignupForm() in js/formcheck.js)
$errors = [];
if (!preg_match($NAME_PATTERN, $name)) {
    $errors[] = 'The display name must have 2 to 30 letters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid e-mail address.';
}
if (!preg_match($PASSWORD_PATTERN, $password)) {
    $errors[] = 'The password needs 8 to 30 characters with at least one letter and one digit.';
}
if ($password !== $password2) {
    $errors[] = 'The two passwords are different.';
}
if (!isset($UNIVERSITIES[$university])) {
    $errors[] = 'Please choose your university.';
}
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $graduation) || $graduation < '2026-12' || $graduation > '2032-12') {
    $errors[] = 'The graduation month must be between December 2026 and December 2032.';
}
if (!isset($LEVELS[$level])) {
    $errors[] = 'Please choose your study level.';
}
if (count($uses) === 0) {
    $errors[] = 'Please tick at least one thing you will use STM for.';
}
if ($terms !== 'accepted') {
    $errors[] = 'You must agree to the terms.';
}
if (count($errors) === 0 && findUser($conn, $email) !== null) {
    $errors[] = 'An account with this e-mail already exists. Please log in instead.';
}

pageTop('Create an account', 'Your new STM account is saved in the users table.');

if (count($errors) > 0) {
    showErrors($errors, '../pages/login.html#signup');
} else {
    $hash = password_hash($password, PASSWORD_DEFAULT);   // one-way hash of the password
    $usesText = implode(',', $uses);
    $stmt = $conn->prepare('INSERT INTO users (display_name, email, password_hash, university, graduation, study_level, uses)
                            VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssssss', $name, $email, $hash, $university, $graduation, $level, $usesText);
    $stmt->execute();
    $newId = $conn->insert_id;

    // how many users does STM have now?
    $count = $conn->query('SELECT COUNT(*) AS total FROM users')->fetch_assoc()['total'];
    ?>
    <div class="alert alert-success" role="alert">Welcome to STM, <strong><?php echo h($name); ?></strong>! Your account was created. You are user number <?php echo (int) $count; ?>.</div>
    <table class="table table-bordered w-auto">
      <caption class="caption-top">Your new account (user id <?php echo $newId; ?>)</caption>
      <tbody>
        <tr><th scope="row">Display name</th><td><?php echo h($name); ?></td></tr>
        <tr><th scope="row">E-mail</th><td><?php echo h($email); ?></td></tr>
        <tr><th scope="row">Password</th><td>Saved safely as a hash (<?php echo strlen($hash); ?> characters)</td></tr>
        <tr><th scope="row">University</th><td><?php echo h($UNIVERSITIES[$university]); ?></td></tr>
        <tr><th scope="row">Expected graduation</th><td><?php echo h(date('F Y', strtotime($graduation . '-01'))); ?></td></tr>
        <tr><th scope="row">Study level</th><td><?php echo h($LEVELS[$level]); ?></td></tr>
        <tr><th scope="row">Will use STM for</th><td><?php echo h(namesOf($usesText, $USES)); ?></td></tr>
      </tbody>
    </table>
    <a class="btn btn-primary" href="../pages/login.html">Log in now</a>
    <?php
}
pageBottom();
