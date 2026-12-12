<?php
/* =====================================================================
   courses.php  –  Courses from the database, using the PHP class Course
   Receives: course_search (GET) from the search form of pages/courses.html
             or from the search form on this page.
   1. SELECT the courses (all, or only the ones that match the search).
   2. Every row becomes a Course object -> an array of objects.
   3. displayCourses() loops over the array and writes the XHTML table.
   ===================================================================== */
require 'db.php';
require 'layout.php';
require 'Course.php';

$search = field('course_search');
if (strlen($search) > 50) {                 // a search text longer than 50 characters is cut
    $search = substr($search, 0, 50);
}
$courses = loadCourses($conn, $search);      // array of Course objects

pageTop('Courses', 'The courses table of the MySQL database, shown with the PHP class Course.');
?>
    <form class="row g-2 align-items-end mb-4" action="courses.php" method="get">
      <div class="col-md-6">
        <label for="course_search" class="form-label">Search courses</label>
        <input type="text" class="form-control" id="course_search" name="course_search" maxlength="50"
               value="<?php echo h($search); ?>" placeholder="Course name, code, semester or instructor" />
      </div>
      <div class="col-md-6 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Search</button>
        <a class="btn btn-outline-secondary" href="courses.php">Show all</a>
        <a class="btn btn-outline-primary ms-auto" href="../pages/courses.html#addCourseForm">+ Add a course</a>
      </div>
    </form>

<?php if ($search !== '') { ?>
    <p>Results for <strong>"<?php echo h($search); ?>"</strong>:</p>
<?php } ?>
<?php displayCourses($courses); ?>
<?php
pageBottom();
