<?php
/* =====================================================================
   users_lib.php  –  Names used by login.php, signup.php and profile.php
   ===================================================================== */
$UNIVERSITIES = ['squ' => 'Sultan Qaboos University', 'utas' => 'University of Technology and Applied Sciences',
                 'gutech' => 'German University of Technology in Oman', 'other' => 'Other'];
$LEVELS = ['foundation' => 'Foundation', 'undergraduate' => 'Undergraduate', 'postgraduate' => 'Postgraduate'];
$USES = ['courses' => 'Course tasks', 'exams' => 'Exams', 'group_projects' => 'Group projects', 'personal' => 'Personal & religious tasks'];
$MAJORS = ['cs' => 'Computer Science', 'ce' => 'Computer Engineering', 'it' => 'Information Technology', 'other' => 'Other'];
$LEADS = ['2h' => '2 hours', '24h' => '24 hours', '48h' => '2 days', '1w' => '1 week'];
$CHANNELS = ['browser' => 'Browser notification', 'email' => 'E-mail', 'sms' => 'SMS', 'digest' => 'Daily digest'];
$ABOUT = ['deadlines' => 'Deadlines', 'exams' => 'Exams', 'goals' => 'Goal check-ins'];
$WEEK_STARTS = ['sunday' => 'Sunday', 'saturday' => 'Saturday', 'monday' => 'Monday'];

// "courses,exams" -> "Course tasks, Exams" using one of the lists above
function namesOf($text, $list)
{
    if ($text === null || $text === '') {
        return '–';
    }
    $names = [];
    foreach (explode(',', $text) as $key) {
        if (isset($list[$key])) {
            $names[] = $list[$key];
        }
    }
    return implode(', ', $names);
}

// findUser(): SELECT one user by e-mail (null if not found)
function findUser($conn, $email)
{
    $stmt = $conn->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// The same patterns as js/formcheck.js (checked again on the server)
$NAME_PATTERN = '/^[\p{L}][\p{L} .\'-]{0,28}[\p{L}.]$/u';
$PASSWORD_PATTERN = '/^(?=.*[A-Za-z])(?=.*\d).{8,30}$/';
$PHONE_PATTERN = '/^(\+968|00968)?[ -]?[79]\d{3}[ -]?\d{4}$/';
