<?php
/* =====================================================================
   contact.php  –  Save a message (form "contactForm" in pages/contact.html)
   1. Check the fields. 2. INSERT INTO messages. 3. Show the message
   and the number of messages per subject (GROUP BY).
   ===================================================================== */
require 'db.php';
require 'layout.php';

$subjects = ['general' => 'General question', 'technical' => 'Technical problem', 'feature' => 'Feature request', 'privacy' => 'Data & privacy'];

$name = field('contact_name');
$email = strtolower(field('contact_email'));
$subject = field('contact_subject');
$replyBy = field('contact_reply', 'email');
$message = field('contact_message');
$newsletter = field('contact_newsletter') === 'yes' ? 1 : 0;

$errors = [];
if ($name === '' || strlen($name) > 60) {
    $errors[] = 'Please enter your display name (at most 60 characters).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid e-mail address.';
}
if (!isset($subjects[$subject])) {
    $errors[] = 'Please choose a subject.';
}
if (!in_array($replyBy, ['email', 'none'])) {
    $errors[] = 'Please choose how we should reply.';
}
if (strlen($message) < 10 || strlen($message) > 2000) {
    $errors[] = 'The message must have 10 to 2000 characters.';
}

pageTop('Contact us', 'Thank you for writing to the STM team.');

if (count($errors) > 0) {
    showErrors($errors, '../pages/contact.html');
} else {
    $stmt = $conn->prepare('INSERT INTO messages (name, email, subject, reply_by, message, newsletter) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssssi', $name, $email, $subject, $replyBy, $message, $newsletter);
    $stmt->execute();
    $newId = $conn->insert_id;

    $counts = $conn->query('SELECT subject, COUNT(*) AS total FROM messages GROUP BY subject ORDER BY total DESC');
    ?>
    <div class="alert alert-success" role="alert">
      Thank you, <?php echo h($name); ?>! Your message number <?php echo $newId; ?> was received.
      <?php echo $replyBy === 'email' ? 'We will answer you at ' . h($email) . ' within two working days.' : 'You asked for no reply.'; ?>
    </div>
    <div class="row g-4">
      <div class="col-lg-7">
        <table class="table table-bordered">
          <caption class="caption-top">Your message</caption>
          <tbody>
            <tr><th scope="row">Name</th><td><?php echo h($name); ?></td></tr>
            <tr><th scope="row">E-mail</th><td><?php echo h($email); ?></td></tr>
            <tr><th scope="row">Subject</th><td><?php echo h($subjects[$subject]); ?></td></tr>
            <tr><th scope="row">Message</th><td><?php echo nl2br(h($message)); ?></td></tr>
            <tr><th scope="row">Newsletter</th><td><?php echo $newsletter ? 'Yes' : 'No'; ?></td></tr>
          </tbody>
        </table>
      </div>
      <div class="col-lg-5">
        <table class="table table-bordered table-sm">
          <caption class="caption-top">All messages per subject</caption>
          <thead class="table-light"><tr><th scope="col">Subject</th><th scope="col">Messages</th></tr></thead>
          <tbody>
          <?php while ($c = $counts->fetch_assoc()) { ?>
            <tr><td><?php echo h($subjects[$c['subject']]); ?></td><td class="text-end"><?php echo (int) $c['total']; ?></td></tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
    <a class="btn btn-outline-primary" href="../pages/contact.html">&#8592; Back to Contact Us</a>
    <?php
}
pageBottom();
