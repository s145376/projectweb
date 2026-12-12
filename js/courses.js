/* =====================================================================
   courses.js  –  Courses page (pages/courses.html)

   This file does four things:
   1. Defines the object type "Course" (constructor function).
   2. Keeps all courses in an array called "courses".
   3. Shows the array in the (empty) workload table using displayCourses().
   4. Lets the user ADD a course and SEARCH the courses.
   5. (Improvements) Keeps the courses after a reload with localStorage
      and shows short Bootstrap toasts (toast.js) instead of alert boxes.
   6. (Part 4) The forms can also be sent to PHP pages that work with
      the MySQL database (php/courses.php and php/add_course.php).
   ===================================================================== */


/* ---------------------------------------------------------------------
   1. OBJECT TYPE
   --------------------------------------------------------------------- */
function Course(semester, code, name, instructor, credits, assignments, exams, projects, open, done) {
  this.semester = semester;       // for example "Fall 2026"
  this.code = code;               // for example "COMP3700"
  this.name = name;               // course name
  this.instructor = instructor;   // instructor name or "TBA"
  this.credits = credits;         // credit hours (number)
  this.assignments = assignments; // number of assignments
  this.exams = exams;             // number of exams
  this.projects = projects;       // number of projects
  this.open = open;               // tasks still open
  this.done = done;               // tasks finished
}


/* ---------------------------------------------------------------------
   2. ARRAY OF OBJECTS (the real data of the old XHTML table)
   makeSampleCourses() returns a NEW copy of the sample courses. It is
   used on the first visit and by the "Reset sample data" button.
   --------------------------------------------------------------------- */
function makeSampleCourses() {
  return [
    new Course('Fall 2026', 'COMP3700', 'Web Computing', 'Dr. Ahmed Soleimani', 3, 2, 2, 2, 2, 4),
    new Course('Fall 2026', 'COMP3600', 'Intelligent Systems', 'TBA', 3, 1, 3, 1, 2, 3),
    new Course('Fall 2026', 'COMP3205', 'Database Systems', 'TBA', 3, 2, 1, 1, 3, 1),
    new Course('Fall 2026', 'MATH2108', 'Calculus II', 'TBA', 4, 4, 3, 0, 2, 5)
  ];
}


/* ---------------------------------------------------------------------
   KEEP THE DATA AFTER A RELOAD (localStorage, key "stm_courses")
   The array is saved as JSON text after every change. When the page
   opens, the text is read and every course is rebuilt with new Course(),
   so the objects have the Course type again. All storage calls are in
   try / catch because a browser can block the storage.
   --------------------------------------------------------------------- */
var COURSE_KEY = 'stm_courses';

function saveCourses() {
  try {
    localStorage.setItem(COURSE_KEY, JSON.stringify(courses));
  } catch (error) {
    // storage is blocked: the page still works without saving
  }
}

function loadCourses() {
  try {
    var text = localStorage.getItem(COURSE_KEY);
    if (text === null) {
      return makeSampleCourses();          // first visit
    }
    var plain = JSON.parse(text);
    var list = [];
    for (var i = 0; i < plain.length; i++) {
      var c = plain[i];
      list.push(new Course(c.semester, c.code, c.name, c.instructor, c.credits,
        c.assignments, c.exams, c.projects, c.open, c.done));
    }
    return list;
  } catch (error) {
    return makeSampleCourses();            // the saved text could not be read
  }
}

var courses = loadCourses();


/* ---------------------------------------------------------------------
   3. FUNCTION THAT DISPLAYS AN ARRAY IN THE TABLE
   It deletes the old rows, adds one row for each course, and writes a
   "Total" row at the bottom of the table.
   --------------------------------------------------------------------- */

// Add one cell (td) with a text to a row
function addCourseCell(row, text) {
  var cell = document.createElement('td');
  cell.textContent = text;
  row.appendChild(cell);
}

// THE FUNCTION: show a list of courses in the table
function displayCourses(list) {
  var body = document.getElementById('courseBody');
  var foot = document.getElementById('courseFoot');
  body.innerHTML = '';   // remove the old rows
  foot.innerHTML = '';

  // the totals are calculated while we add the rows
  var totalCredits = 0, totalAssignments = 0, totalExams = 0;
  var totalProjects = 0, totalOpen = 0, totalDone = 0;

  for (var i = 0; i < list.length; i++) {
    var c = list[i];
    var row = document.createElement('tr');
    addCourseCell(row, c.semester);
    addCourseCell(row, c.code);
    addCourseCell(row, c.name);
    addCourseCell(row, c.instructor);
    addCourseCell(row, c.credits);
    addCourseCell(row, c.assignments);
    addCourseCell(row, c.exams);
    addCourseCell(row, c.projects);
    addCourseCell(row, c.open);
    addCourseCell(row, c.done);
    body.appendChild(row);

    // add this course to the totals
    totalCredits = totalCredits + c.credits;
    totalAssignments = totalAssignments + c.assignments;
    totalExams = totalExams + c.exams;
    totalProjects = totalProjects + c.projects;
    totalOpen = totalOpen + c.open;
    totalDone = totalDone + c.done;
  }

  // if the list is empty, show a message
  if (list.length === 0) {
    var emptyRow = document.createElement('tr');
    var emptyCell = document.createElement('td');
    emptyCell.colSpan = 10;
    emptyCell.className = 'text-center text-muted';
    emptyCell.textContent = 'No courses found.';
    emptyRow.appendChild(emptyCell);
    body.appendChild(emptyRow);
  }

  // the "Total" row
  var totalRow = document.createElement('tr');
  var label = document.createElement('th');
  label.colSpan = 4;
  label.textContent = 'Total';
  totalRow.appendChild(label);
  addCourseCell(totalRow, totalCredits);
  addCourseCell(totalRow, totalAssignments);
  addCourseCell(totalRow, totalExams);
  addCourseCell(totalRow, totalProjects);
  addCourseCell(totalRow, totalOpen);
  addCourseCell(totalRow, totalDone);
  foot.appendChild(totalRow);

  // tell the user how many courses are shown
  document.getElementById('courseCount').textContent =
    'Showing ' + list.length + ' of ' + courses.length + ' courses.';
}


/* ---------------------------------------------------------------------
   4a. ADD A NEW COURSE
   We read the form, create a new Course object, push it into the array
   and show the array again. A new course has no assessments yet, so the
   numbers are 0.
   --------------------------------------------------------------------- */
var courseForm = document.getElementById('addCourseForm');

// The "Add course" button (type="button") adds the course on this page only.
// The "Save to database" button submits the form to php/add_course.php
// (validation.js stops it if a field is wrong).
document.getElementById('addCourseButton').addEventListener('click', function () {
  if (!courseForm.checkValidity()) {
    courseForm.classList.add('was-validated');    // show the red messages
    return;
  }

  // the text of the chosen semester, for example "Spring 2027"
  var select = courseForm.elements['course_semester'];
  var semesterName = select.options[select.selectedIndex].text;

  // code in capital letters; if it is empty use a dash
  var code = courseForm.elements['course_code'].value.trim().toUpperCase();
  if (code === '') {
    code = '-';
  }

  // instructor: use "TBA" (to be announced) if the box is empty
  var instructor = courseForm.elements['course_instructor'].value.trim();
  if (instructor === '') {
    instructor = 'TBA';
  }

  var newCourse = new Course(
    semesterName,
    code,
    courseForm.elements['course_name'].value.trim(),
    instructor,
    Number(courseForm.elements['course_credits'].value),
    0, 0, 0, 0, 0
  );
  courses.push(newCourse);
  saveCourses();

  displayCourses(courses);

  courseForm.reset();
  courseForm.classList.remove('was-validated');

  showToast('The course "' + newCourse.name + '" was added to the workload table.');
});


/* ---------------------------------------------------------------------
   4b. SEARCH THE COURSES
   searchCourses() returns a NEW array with the courses whose semester,
   code, name or instructor contains the text.
   --------------------------------------------------------------------- */
function searchCourses(text) {
  var result = [];
  text = text.trim().toLowerCase();

  for (var i = 0; i < courses.length; i++) {
    var c = courses[i];
    var words = (c.semester + ' ' + c.code + ' ' + c.name + ' ' + c.instructor).toLowerCase();
    if (words.indexOf(text) !== -1) {      // -1 means "not found"
      result.push(c);
    }
  }
  return result;
}

// Part 4: the search form is sent to php/courses.php (database search).
// On this page the table is filtered at once while the user types.
document.getElementById('course_search').addEventListener('input', function () {
  displayCourses(searchCourses(document.getElementById('course_search').value));
});

// "Show all" button
document.getElementById('showAllCourses').addEventListener('click', function () {
  document.getElementById('course_search').value = '';
  displayCourses(courses);
});

// "Reset sample data": forget the saved courses and show the samples again
document.getElementById('resetCoursesButton').addEventListener('click', function () {
  if (confirm('Remove your saved courses and show the original sample courses?')) {
    try {
      localStorage.removeItem(COURSE_KEY);
    } catch (error) {
      // storage is blocked: nothing to remove
    }
    courses = makeSampleCourses();
    document.getElementById('course_search').value = '';
    displayCourses(courses);
    showToast('The sample courses are back.', 'secondary');
  }
});


/* ---------------------------------------------------------------------
   5. START: show all courses when the page opens
   --------------------------------------------------------------------- */
displayCourses(courses);
