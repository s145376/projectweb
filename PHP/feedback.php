<?php
/* =====================================================================
   feedback.php  –  Save the questionnaire (form "feedbackForm" in
   pages/questionnaire.html). The JavaScript of questionnaire.js has
   already checked the answers; PHP checks them again, saves them with
   INSERT, and shows the answers and the average results of all
   feedback in the database (AVG, COUNT, SUM).
   ===================================================================== */
require 'db.php';
require 'layout.php';

$levels = ['foundation' => 'Foundation', 'undergraduate' => 'Undergraduate', 'postgraduate' => 'Postgraduate'];
$ratings = [5 => 'Very satisfied', 4 => 'Satisfied', 3 => 'Neutral', 2 => 'Unsatisfied', 1 => 'Very unsatisfied'];
$featureNames = ['dashboard' => 'Dashboard', 'calendar' => 'Calendar', 'courses' => 'Courses', 'goals' => 'Goals'];

$name = field('fb_name');
$email = strtolower(field('fb_email'));
$phone = field('fb_phone');
$studentId = field('fb_id');
$level = field('fb_level');
$rating = (int) field('fb_rating', 0);
$features = listField('fb_features', array_keys($featureNames));
$ease = (int) field('fb_ease', 5);
$recommend = field('fb_recommend') === 'yes' ? 1 : 0;
$comments = field('fb_comments');

// ---- the same rules as questionnaire.js
$errors = [];
if (!preg_match('/^[\p{L}]{2,}(?:[ \'-][\p{L}]{2,}){1,3}$/u', $name)) {
    $errors[] = 'The full name must have 2 to 4 words with letters only.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid e-mail address.';
}
if (!preg_match('/^(?:\+968|00968)?[ -]?[79]\d{3}[ -]?\d{4}$/', $phone)) {
    $errors[] = 'The mobile number must be an Omani number.';
}
if (!preg_match('/^1\d{5}$/', $studentId)) {
    $errors[] = 'The student ID must have 6 digits and start with 1.';
}
if (!isset($levels[$level])) {
    $errors[] = 'Please choose your study level.';
}
if (!isset($ratings[$rating])) {
    $errors[] = 'Please choose how satisfied you are.';
}
if (count($features) === 0) {
    $errors[] = 'Please tick at least one part of STM.';
}
if ($ease < 1 || $ease > 10) {
    $errors[] = 'The ease must be from 1 to 10.';
}
if (str_word_count($comments) < 8) {
    $errors[] = 'Please write at least 8 words of comments.';
}

pageTop('Feedback', 'Thank you for helping us improve STM.');

if (count($errors) > 0) {
    showErrors($errors, '../pages/questionnaire.html');
} else {
    $featuresText = implode(',', $features);
    $stmt = $conn->prepare('INSERT INTO feedback (full_name, email, phone, student_id, study_level, rating, features, ease, recommend, comments)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssssisiis', $name, $email, $phone, $studentId, $level, $rating, $featuresText, $ease, $recommend, $comments);
    $stmt->execute();

    // ---- results of ALL feedback (aggregate functions)
    $stats = $conn->query('SELECT COUNT(*) AS answers, AVG(rating) AS avg_rating, AVG(ease) AS avg_ease,
                           SUM(recommend) AS recommenders FROM feedback')->fetch_assoc();
    $featureNamesShown = [];
    foreach ($features as $f) {
        $featureNamesShown[] = $featureNames[$f];
    }
    ?>
    <div class="alert alert-success" role="alert">Thank you, <?php echo h($name); ?>! Your feedback was saved.</div>
    <div class="row g-4">
      <div class="col-lg-7">
        <table class="table table-bordered">
          <caption class="caption-top">Your answers</caption>
          <tbody>
            <tr><th scope="row">Full name</th><td><?php echo h($name); ?></td></tr>
            <tr><th scope="row">E-mail</th><td><?php echo h($email); ?></td></tr>
            <tr><th scope="row">Mobile</th><td><?php echo h($phone); ?></td></tr>
            <tr><th scope="row">Student ID</th><td><?php echo h($studentId); ?></td></tr>
            <tr><th scope="row">Study level</th><td><?php echo h($levels[$level]); ?></td></tr>
            <tr><th scope="row">Satisfaction</th><td><?php echo h($ratings[$rating]); ?> (<?php echo $rating; ?> / 5)</td></tr>
            <tr><th scope="row">Parts used</th><td><?php echo h(implode(', ', $featureNamesShown)); ?></td></tr>
            <tr><th scope="row">Ease of use</th><td><?php echo $ease; ?> / 10</td></tr>
            <tr><th scope="row">Would recommend</th><td><?php echo $recommend ? 'Yes' : 'No'; ?></td></tr>
            <tr><th scope="row">Comments</th><td><?php echo nl2br(h($comments)); ?></td></tr>
          </tbody>
        </table>
      </div>
      <div class="col-lg-5">
        <table class="table table-bordered">
          <caption class="caption-top">All feedback so far</caption>
          <tbody>
            <tr><th scope="row">Answers</th><td class="text-end"><?php echo (int) $stats['answers']; ?></td></tr>
            <tr><th scope="row">Average satisfaction</th><td class="text-end"><?php echo number_format($stats['avg_rating'], 1); ?> / 5</td></tr>
            <tr><th scope="row">Average ease of use</th><td class="text-end"><?php echo number_format($stats['avg_ease'], 1); ?> / 10</td></tr>
            <tr><th scope="row">Would recommend STM</th><td class="text-end"><?php echo round($stats['recommenders'] * 100 / $stats['answers']); ?>%</td></tr>
          </tbody>
        </table>
      </div>
    </div>
    <a class="btn btn-outline-primary" href="../index.html">&#8592; Back to the dashboard</a>
    <?php
}
pageBottom();
