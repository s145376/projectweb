<?php
/* =====================================================================
   profile.php  –  UPDATE the profile (form "profileForm" in pages/profile.html)
   1. Check the fields again on the server.
   2. SELECT the user by e-mail and check the current password.
   3. UPDATE users SET ... WHERE id = ?  (and the password if a new one was typed)
   4. Show the saved profile in a table.
   ===================================================================== */
require 'db.php';
require 'layout.php';
require 'users_lib.php';

$name = field('display_name');
$email = strtolower(field('profile_email'));
$phone = field('profile_phone');
$major = field('profile_major');
$bio = field('profile_bio');
$lead = field('reminder_lead');
$channels = listField('notify_channels', array_keys($CHANNELS));
$about = listField('notify_about', array_keys($ABOUT));
$quietFrom = field('quiet_from');
$quietTo = field('quiet_to');
$accent = field('accent_color', '#2474e5');
$weekStart = field('week_start');
$current = field('current_password');
$newPassword = field('new_password');
$newPassword2 = field('new_password_confirm');

// the picture: only its name is kept (the file itself is not stored in this version)
$photo = '';
if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
    $photo = basename($_FILES['profile_photo']['name']);
}

// ---- server-side validation (the same rules as validateProfileForm() in js/formcheck.js)
$errors = [];
if (!preg_match($NAME_PATTERN, $name)) {
    $errors[] = 'The display name must have 2 to 30 letters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid e-mail address.';
}
if ($phone !== '' && !preg_match($PHONE_PATTERN, $phone)) {
    $errors[] = 'The mobile number must be an Omani number (8 digits starting with 7 or 9).';
}
if (in_array('sms', $channels) && $phone === '') {
    $errors[] = 'SMS alerts need a mobile number.';
}
if (!isset($MAJORS[$major])) {
    $errors[] = 'Please choose your major.';
}
if ($photo !== '' && !preg_match('/\.(jpe?g|png|gif|svg)$/i', $photo)) {
    $errors[] = 'The profile picture must be a .jpg, .png, .gif or .svg file.';
}
if (strlen($bio) > 200) {
    $errors[] = 'The bio can have at most 200 characters.';
}
if (!isset($LEADS[$lead])) {
    $errors[] = 'Please choose when to be reminded.';
}
if (count($channels) === 0) {
    $errors[] = 'Please choose at least one notification channel.';
}
if (count($about) === 0) {
    $errors[] = 'Please tick at least one thing to be notified about.';
}
if (!isTime($quietFrom) || !isTime($quietTo)) {
    $errors[] = 'Please choose the quiet hours.';
} elseif ($quietFrom === $quietTo) {
    $errors[] = 'The quiet hours must start and end at different times.';
}
if (!preg_match('/^#[0-9a-fA-F]{6}$/', $accent)) {
    $errors[] = 'The accent colour is not correct.';
}
if (!isset($WEEK_STARTS[$weekStart])) {
    $errors[] = 'Please choose the first day of the week.';
}
if ($newPassword !== '') {
    if (!preg_match($PASSWORD_PATTERN, $newPassword)) {
        $errors[] = 'The new password needs 8 to 30 characters with a letter and a digit.';
    } elseif ($newPassword !== $newPassword2) {
        $errors[] = 'The two new passwords are different.';
    }
}

// ---- the account must exist and the current password must be right
$user = null;
if (count($errors) === 0) {
    $user = findUser($conn, $email);
    if ($user === null) {
        $errors[] = 'There is no account with the e-mail ' . $email . '.';
    } elseif (!password_verify($current, $user['password_hash'])) {
        $errors[] = 'The current password is wrong, so nothing was changed.';
    }
}

pageTop('Profile & settings', 'Your profile is saved in the users table.');

if (count($errors) > 0) {
    showErrors($errors, '../pages/profile.html');
} else {
    // ---- UPDATE the row of this user
    $channelsText = implode(',', $channels);
    $aboutText = implode(',', $about);
    $phoneValue = ($phone === '') ? null : $phone;
    $bioValue = ($bio === '') ? null : $bio;
    $photoValue = ($photo === '') ? $user['photo'] : $photo;    // keep the old picture name if no new file
    $id = (int) $user['id'];

    $stmt = $conn->prepare('UPDATE users SET display_name = ?, phone = ?, major = ?, bio = ?, photo = ?, reminder_lead = ?,
                            channels = ?, notify_about = ?, quiet_from = ?, quiet_to = ?, accent_color = ?, week_start = ?
                            WHERE id = ?');
    $stmt->bind_param('ssssssssssssi', $name, $phoneValue, $major, $bioValue, $photoValue, $lead,
        $channelsText, $aboutText, $quietFrom, $quietTo, $accent, $weekStart, $id);
    $stmt->execute();

    $passwordChanged = false;
    if ($newPassword !== '') {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->bind_param('si', $hash, $id);
        $stmt->execute();
        $passwordChanged = true;
    }

    $saved = findUser($conn, $email);     // read the row again after the UPDATE
    ?>
    <div class="alert alert-success" role="alert">Your profile was saved<?php echo $passwordChanged ? ' and your password was changed' : ''; ?>.</div>
    <table class="table table-bordered table-striped w-auto">
      <caption class="caption-top">Your profile in the database (user id <?php echo $id; ?>)</caption>
      <tbody>
        <tr><th scope="row">Display name</th><td><?php echo h($saved['display_name']); ?></td></tr>
        <tr><th scope="row">E-mail</th><td><?php echo h($saved['email']); ?></td></tr>
        <tr><th scope="row">Mobile</th><td><?php echo h($saved['phone'] ?? '–'); ?></td></tr>
        <tr><th scope="row">Major</th><td><?php echo h($MAJORS[$saved['major']]); ?></td></tr>
        <tr><th scope="row">Picture</th><td><?php echo h($saved['photo'] ?? '–'); ?></td></tr>
        <tr><th scope="row">Bio</th><td><?php echo h($saved['bio'] ?? '–'); ?></td></tr>
        <tr><th scope="row">Reminder</th><td><?php echo h($LEADS[$saved['reminder_lead']]); ?> before a deadline</td></tr>
        <tr><th scope="row">Channels</th><td><?php echo h(namesOf($saved['channels'], $CHANNELS)); ?></td></tr>
        <tr><th scope="row">Notify about</th><td><?php echo h(namesOf($saved['notify_about'], $ABOUT)); ?></td></tr>
        <tr><th scope="row">Quiet hours</th><td><?php echo h(niceTime($saved['quiet_from']) . ' – ' . niceTime($saved['quiet_to'])); ?></td></tr>
        <tr><th scope="row">Accent colour</th><td><?php echo h($saved['accent_color']); ?></td></tr>
        <tr><th scope="row">Week starts on</th><td><?php echo h($WEEK_STARTS[$saved['week_start']]); ?></td></tr>
      </tbody>
    </table>
    <a class="btn btn-outline-primary" href="../pages/profile.html">&#8592; Back to the profile page</a>
    <?php
}
pageBottom();
