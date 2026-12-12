# STM – Student Task Management (Part 4: PHP and MySQL)

COMP3700 – Introduction to Web Computing – Fall 2026  
Team: Abdulrhman Khalfan Al-Degheishi (143052), Hamed Hilal Al-Shekaili (145376)

## How to run (XAMPP)

1. Copy the whole folder to `C:\xampp\htdocs\projectweb` (Windows) or `/Applications/XAMPP/htdocs/projectweb` (Mac).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open <http://localhost/phpmyadmin>, click **Import**, choose `sql/stm_db.sql` and press **Go**.
   The database `stm_db` is created with 9 tables and sample records.
4. Open <http://localhost/projectweb/index.html>.

`php/db.php` uses the XAMPP defaults (user `root`, no password). Change them there if needed.
All sample accounts use the password **stm12345** (for example `s145376@student.squ.edu.om`).

The HTML pages also open on GitHub Pages, but the PHP pages only work on a PHP server such as XAMPP.

## Folders

```
index.html                 Dashboard (home page)
pages/
  calendar.html            Calendar (day / week / month view)
  courses.html             Courses (dynamic table + add/search)
  goals.html               Goals
  profile.html             Profile (validateProfileForm)
  aboutus.html             About Us
  contact.html             Contact Us
  login.html               Login first, switch to Sign up (validateSignupForm)
  questionnaire.html       Feedback questionnaire
  calculate.html           Study hours calculator
  funpage.html             Sentence builder game
js/
  validation.js            Bootstrap form validation
  formcheck.js             NEW – validateSignupForm() and validateProfileForm()
  login.js                 NEW – login / sign-up switch extras
  calendar.js              NEW – CalEvent object, day / week / month views
  toast.js                 NEW – showToast() Bootstrap toasts
  index.js                 Task object + array + table, live stats, localStorage
  courses.js               Course object + array + table, localStorage
  questionnaire.js         Regular-expression validation
  calculate.js             Calculator logic
  funpage.js               Game
php/
  db.php                   Database connection + helper functions
  layout.php               Same navbar and footer for every PHP page
  Course.php               PHP class Course + displayCourses() + loadCourses()
  courses.php              Courses from the database (array of Course objects)
  add_course.php           INSERT a course
  add_semester.php         INSERT a semester
  tasks_lib.php            Shared task functions
  task_form.php            Shared task form (add / edit)
  add_task.php             INSERT a task
  search_tasks.php         SEARCH tasks (SELECT with criteria)
  manage_tasks.php         List of tasks with Add, Edit and Delete
  update_task.php          UPDATE a task
  delete_task.php          DELETE a task
  calendar_events.php      Events of a day / week / month
  users_lib.php            Shared user functions
  login.php                Log in (password_verify)
  signup.php               Create an account (password_hash)
  profile.php              UPDATE the profile
  add_goal.php             INSERT a goal
  contact.php              Save a contact message
  feedback.php             Save the questionnaire
  calculate.php            Calculator on the server
  db_tables.php            Shows all tables and records
sql/
  stm_db.sql               CREATE TABLE + INSERT script (9 tables)
images/                    Logo and illustrations
```

There is no CSS file: all styling uses Bootstrap 5.3.8 from a CDN.

## Form → PHP page

| Form (page) | PHP page | SQL |
|---|---|---|
| searchForm (index.html) | php/search_tasks.php | SELECT … WHERE |
| addTaskForm (index.html) | php/add_task.php | INSERT |
| loginForm (login.html) | php/login.php | SELECT |
| signupForm (login.html) | php/signup.php | SELECT + INSERT |
| profileForm (profile.html) | php/profile.php | SELECT + UPDATE |
| calendarViewForm (calendar.html) | php/calendar_events.php | SELECT + GROUP BY |
| courseSearchForm (courses.html) | php/courses.php | SELECT (Course class) |
| addSemesterForm (courses.html) | php/add_semester.php | INSERT |
| addCourseForm (courses.html) | php/add_course.php | INSERT |
| goalForm (goals.html) | php/add_goal.php | INSERT |
| contactForm (contact.html) | php/contact.php | INSERT + GROUP BY |
| feedbackForm (questionnaire.html) | php/feedback.php | INSERT + AVG |
| calcForm (calculate.html) | php/calculate.php | INSERT + SELECT |
