<?php
/* =====================================================================
   db.php  –  Connection to the MySQL database + small helper functions
   Every PHP page starts with:   require 'db.php';

   The settings below are the XAMPP defaults (user "root", no password).
   Change them if your MySQL server uses another user or password.
   ===================================================================== */

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'stm_db';

// Make mysqli throw an exception when a query fails, so we can catch it
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset('utf8mb4');            // Arabic letters and "–" are saved correctly
} catch (mysqli_exception $e) {
    // The database is not ready: show a friendly message and stop
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8" /><title>Database error</title></head><body>';
    echo '<h1>Cannot connect to the database</h1>';
    echo '<p>Start MySQL in XAMPP and import <strong>sql/stm_db.sql</strong> in phpMyAdmin, then try again.</p>';
    echo '</body></html>';
    exit;
}


/* ---------------------------------------------------------------------
   HELPER FUNCTIONS used by many pages
   --------------------------------------------------------------------- */

// h(): make a value safe before writing it into the XHTML page
// (for example "<script>" becomes "&lt;script&gt;")
function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// field(): read one value of the submitted form (POST or GET) and trim the spaces.
// If the field was not sent, return the default value.
function field($name, $default = '')
{
    if (isset($_POST[$name])) {
        return is_array($_POST[$name]) ? $_POST[$name] : trim($_POST[$name]);
    }
    if (isset($_GET[$name])) {
        return is_array($_GET[$name]) ? $_GET[$name] : trim($_GET[$name]);
    }
    return $default;
}

// listField(): read a group of check boxes (name="x[]") as an array.
// Only the values in $allowed are kept, so nobody can send other values.
function listField($name, $allowed)
{
    $values = field($name, []);
    if (!is_array($values)) {
        return [];
    }
    return array_values(array_intersect($values, $allowed));
}

// isDate(): true if the text is a real date "YYYY-MM-DD"
function isDate($text)
{
    $d = DateTime::createFromFormat('Y-m-d', $text);
    return $d !== false && $d->format('Y-m-d') === $text;
}

// isTime(): true if the text is a time "HH:MM"
function isTime($text)
{
    return preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $text) === 1;
}

// niceDate(): "2026-10-26" -> "Mon 26 Oct 2026"
function niceDate($text)
{
    return date('D j M Y', strtotime($text));
}

// niceTime(): "23:59:00" -> "11:59 PM"
function niceTime($text)
{
    return date('g:i A', strtotime($text));
}

// priorityBadge(): Bootstrap colour for High / Medium / Low
function priorityBadge($priority)
{
    $colors = ['High' => 'danger', 'Medium' => 'warning', 'Low' => 'success'];
    return '<span class="badge text-bg-' . $colors[$priority] . '">' . h($priority) . '</span>';
}

// showErrors(): a red Bootstrap box with the list of mistakes + a "Go back" button
function showErrors($errors, $backLink)
{
    echo '<div class="alert alert-danger" role="alert">';
    echo '<h2 class="h5">The form was not saved</h2><ul class="mb-0">';
    foreach ($errors as $error) {
        echo '<li>' . h($error) . '</li>';
    }
    echo '</ul></div>';
    echo '<a class="btn btn-outline-primary" href="' . h($backLink) . '">&#8592; Go back to the form</a>';
}
