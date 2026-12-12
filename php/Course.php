<?php
/* =====================================================================
   Course.php  –  The PHP class "Course" + the function displayCourses()
   Used by courses.php and add_course.php.

   One Course object = ONE RECORD (one row) of the "courses" table.
   It has the same properties as the JavaScript Course object of Part 3
   (js/courses.js), so the website uses the same idea on both sides.
   ===================================================================== */

class Course
{
    // ----- attributes (private: only the methods of the class can change them)
    private $id;
    private $semester;
    private $code;
    private $name;
    private $instructor;
    private $credits;
    private $assignments;
    private $exams;
    private $projects;
    private $open;
    private $done;

    // ----- constructor: called by "new Course(...)"
    public function __construct($id, $semester, $code, $name, $instructor, $credits,
                                $assignments = 0, $exams = 0, $projects = 0, $open = 0, $done = 0)
    {
        $this->id = (int) $id;
        $this->semester = $semester;
        $this->code = $code;
        $this->name = $name;
        $this->setInstructor($instructor);       // the set method also checks the value
        $this->setCredits($credits);
        $this->assignments = (int) $assignments;
        $this->exams = (int) $exams;
        $this->projects = (int) $projects;
        $this->open = (int) $open;
        $this->done = (int) $done;
    }

    // ----- a "factory" method: build a Course from one row of a SELECT result
    public static function fromRow($row)
    {
        return new Course($row['id'], $row['semester'], $row['code'], $row['name'], $row['instructor'],
            $row['credits'], $row['assignments'], $row['exams'], $row['projects'],
            $row['open_tasks'], $row['done_tasks']);
    }

    // ----- get methods (read an attribute)
    public function getId()          { return $this->id; }
    public function getSemester()    { return $this->semester; }
    public function getCode()        { return ($this->code === null || $this->code === '') ? '-' : $this->code; }
    public function getName()        { return $this->name; }
    public function getInstructor()  { return $this->instructor; }
    public function getCredits()     { return $this->credits; }
    public function getAssignments() { return $this->assignments; }
    public function getExams()       { return $this->exams; }
    public function getProjects()    { return $this->projects; }
    public function getOpen()        { return $this->open; }
    public function getDone()        { return $this->done; }

    // ----- set methods (change an attribute, with a check)
    public function setInstructor($instructor)
    {
        $instructor = trim((string) $instructor);
        $this->instructor = ($instructor === '') ? 'TBA' : $instructor;   // empty -> "To Be Announced"
    }

    public function setCredits($credits)
    {
        $credits = (int) $credits;
        if ($credits < 1 || $credits > 6) {      // the same rule as the CHECK in the database
            $credits = 3;
        }
        $this->credits = $credits;
    }

    public function setName($name)
    {
        $this->name = trim($name);
    }

    // ----- other methods
    // total number of assessments (assignments + exams + projects)
    public function getTotalAssessments()
    {
        return $this->assignments + $this->exams + $this->projects;
    }

    // percent of the tasks that are finished (0 when the course has no tasks yet)
    public function getProgress()
    {
        $all = $this->open + $this->done;
        if ($all === 0) {
            return 0;
        }
        return round($this->done * 100 / $all);
    }

    // a "heavy" course has 4 or more credits or 6 or more assessments
    public function isHeavy()
    {
        return $this->credits >= 4 || $this->getTotalAssessments() >= 6;
    }
}


/* =====================================================================
   displayCourses($courses, $newId)
   Iterates over the ARRAY OF OBJECTS and writes one XHTML table row
   for every Course. Selection statements (if) choose the colour of the
   row and the progress badge. A "Total" row is added at the end.
   $newId = id of a course that was just added (shown in green), or 0.
   ===================================================================== */
function displayCourses($courses, $newId = 0)
{
    if (count($courses) === 0) {
        echo '<div class="alert alert-warning">No course matches your search.</div>';
        return;
    }

    $totalCredits = 0;
    $totalAssessments = 0;
    $totalOpen = 0;
    $totalDone = 0;

    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered table-striped table-hover align-middle">';
    echo '<caption>' . count($courses) . ' course(s) from the database. Yellow = heavy course, green = just added.</caption>';
    echo '<thead class="table-primary"><tr>'
        . '<th scope="col">Semester</th><th scope="col">Code</th><th scope="col">Course</th>'
        . '<th scope="col">Instructor</th><th scope="col">Credits</th><th scope="col">Assessments</th>'
        . '<th scope="col">Open</th><th scope="col">Done</th><th scope="col">Progress</th></tr></thead><tbody>';

    foreach ($courses as $course) {
        // selection: choose the row colour
        if ($course->getId() === $newId) {
            $rowClass = ' class="table-success"';
        } elseif ($course->isHeavy()) {
            $rowClass = ' class="table-warning"';
        } else {
            $rowClass = '';
        }

        // selection: choose the colour of the progress badge
        $progress = $course->getProgress();
        if ($progress >= 70) {
            $badge = 'success';
        } elseif ($progress >= 40) {
            $badge = 'warning';
        } else {
            $badge = 'secondary';
        }

        echo '<tr' . $rowClass . '>';
        echo '<td>' . h($course->getSemester()) . '</td>';
        echo '<td>' . h($course->getCode()) . '</td>';
        echo '<td>' . h($course->getName()) . '</td>';
        echo '<td>' . h($course->getInstructor()) . '</td>';
        echo '<td class="text-end">' . $course->getCredits() . '</td>';
        echo '<td class="text-end">' . $course->getTotalAssessments() . '</td>';
        echo '<td class="text-end">' . $course->getOpen() . '</td>';
        echo '<td class="text-end">' . $course->getDone() . '</td>';
        echo '<td><span class="badge text-bg-' . $badge . '">' . $progress . '%</span></td>';
        echo '</tr>';

        $totalCredits += $course->getCredits();
        $totalAssessments += $course->getTotalAssessments();
        $totalOpen += $course->getOpen();
        $totalDone += $course->getDone();
    }

    echo '</tbody><tfoot class="table-secondary"><tr><th scope="row" colspan="4">Total</th>'
        . '<td class="text-end">' . $totalCredits . '</td><td class="text-end">' . $totalAssessments . '</td>'
        . '<td class="text-end">' . $totalOpen . '</td><td class="text-end">' . $totalDone . '</td><td></td></tr></tfoot>';
    echo '</table></div>';
}

/* =====================================================================
   loadCourses($conn, $search)
   Runs a SELECT on the courses table and returns an ARRAY OF Course
   OBJECTS. If $search is not empty, only matching courses are returned.
   ===================================================================== */
function loadCourses($conn, $search = '')
{
    if ($search === '') {
        $stmt = $conn->prepare('SELECT * FROM courses ORDER BY semester, code');
    } else {
        // LIKE '%text%' finds the text anywhere in the column
        $like = '%' . $search . '%';
        $stmt = $conn->prepare('SELECT * FROM courses
            WHERE semester LIKE ? OR code LIKE ? OR name LIKE ? OR instructor LIKE ?
            ORDER BY semester, code');
        $stmt->bind_param('ssss', $like, $like, $like, $like);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    $courses = [];                                  // the array of objects
    while ($row = $result->fetch_assoc()) {
        $courses[] = Course::fromRow($row);          // one object for every record
    }
    return $courses;
}
