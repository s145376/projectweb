-- =====================================================================
-- stm_db.sql  –  STM (Student Task Management) database, Part 4
-- COMP3700 – Fall 2026 – Abdulrhman Al-Degheishi (143052), Hamed Al-Shekaili (145376)
--
-- How to use (XAMPP):
--   1. Start Apache and MySQL in the XAMPP Control Panel.
--   2. Open http://localhost/phpmyadmin, click "Import", choose this file, press "Go".
--      (or in a terminal:  mysql -u root < stm_db.sql)
--   3. The database "stm_db" is created with 9 tables and sample records.
--
-- The first three tables match the three JavaScript objects of Part 3:
--   tasks   <->  Task(title, course, workspace, date, time, priority, status)  in js/index.js
--   courses <->  Course(semester, code, name, instructor, credits, ...)        in js/courses.js
--   events  <->  CalEvent(title, date, type, endDate)                          in js/calendar.js
-- The other tables keep the data of the other forms of the website.
-- =====================================================================

SET NAMES utf8mb4;   -- read this file as UTF-8 (for letters like – and Arabic)

DROP DATABASE IF EXISTS stm_db;
CREATE DATABASE stm_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE stm_db;


-- ---------------------------------------------------------------------
-- 1. TASKS  (JavaScript object: Task)
-- ---------------------------------------------------------------------
CREATE TABLE tasks (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title      VARCHAR(150) NOT NULL,
  course     VARCHAR(60)  NOT NULL,                               -- course or category
  workspace  ENUM('Academic','General') NOT NULL,
  task_type  ENUM('assignment','exam','project','personal') NOT NULL DEFAULT 'assignment',
  due_date   DATE         NOT NULL,
  due_time   TIME         NOT NULL DEFAULT '23:59:00',
  priority   ENUM('High','Medium','Low') NOT NULL DEFAULT 'Medium',
  status     ENUM('Not completed','Completed') NOT NULL DEFAULT 'Not completed',
  notes      VARCHAR(500) NULL,
  reminders  VARCHAR(30)  NULL,                                   -- e.g. "24h,email"
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT chk_task_title CHECK (CHAR_LENGTH(title) >= 2)
) ENGINE=InnoDB;

INSERT INTO tasks (title, course, workspace, task_type, due_date, due_time, priority, status, notes) VALUES
('Term project Part II – static website', 'Web Computing', 'Academic', 'project', '2026-10-26', '23:59', 'High', 'Not completed', 'Ten XHTML pages and the report'),
('Quiz 3 – search algorithms', 'Intelligent Systems', 'Academic', 'exam', '2026-10-21', '10:00', 'High', 'Not completed', 'Chapters 3 and 4'),
('ER diagram – rental system', 'Database Systems', 'Academic', 'assignment', '2026-10-28', '17:00', 'Medium', 'Not completed', NULL),
('Problem set 6', 'Calculus II', 'Academic', 'assignment', '2026-10-19', '08:00', 'Medium', 'Not completed', NULL),
('Project Part I – game README', 'Intelligent Systems', 'Academic', 'project', '2026-10-15', '23:59', 'Low', 'Completed', NULL),
('Lab 4 – SQL joins', 'Database Systems', 'Academic', 'assignment', '2026-10-30', '14:00', 'Medium', 'Not completed', 'Bring the lab sheet'),
('Midterm revision – integrals', 'Calculus II', 'Academic', 'exam', '2026-10-27', '09:00', 'High', 'Not completed', NULL),
('Read chapter 7 – knowledge representation', 'Intelligent Systems', 'Academic', 'assignment', '2026-11-01', '20:00', 'Low', 'Not completed', NULL),
('Read Quran – 1 juz', 'Religious', 'General', 'personal', '2026-10-21', '21:00', 'Medium', 'Not completed', NULL),
('Gym session', 'Wellness', 'General', 'personal', '2026-10-20', '18:00', 'Low', 'Completed', NULL),
('Computer club meeting', 'Club activity', 'General', 'personal', '2026-10-18', '13:00', 'Low', 'Completed', NULL),
('Call family', 'Personal', 'General', 'personal', '2026-10-22', '19:00', 'Low', 'Not completed', NULL),
('Pay mobile bill', 'Personal', 'General', 'personal', '2026-10-20', '12:00', 'Medium', 'Completed', NULL),
('Term project Part IV – PHP and MySQL', 'Web Computing', 'Academic', 'project', '2026-12-07', '23:59', 'High', 'Not completed', 'Database, PHP pages, report and GitHub');


-- ---------------------------------------------------------------------
-- 2. COURSES  (JavaScript object: Course)
-- ---------------------------------------------------------------------
CREATE TABLE courses (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  semester    VARCHAR(20)  NOT NULL,                              -- e.g. "Fall 2026"
  code        VARCHAR(8)   NULL,                                  -- e.g. "COMP3700" (optional)
  name        VARCHAR(80)  NOT NULL,
  instructor  VARCHAR(60)  NOT NULL DEFAULT 'TBA',
  credits     TINYINT UNSIGNED NOT NULL DEFAULT 3,
  assignments TINYINT UNSIGNED NOT NULL DEFAULT 0,
  exams       TINYINT UNSIGNED NOT NULL DEFAULT 0,
  projects    TINYINT UNSIGNED NOT NULL DEFAULT 0,
  open_tasks  TINYINT UNSIGNED NOT NULL DEFAULT 0,
  done_tasks  TINYINT UNSIGNED NOT NULL DEFAULT 0,
  class_days  VARCHAR(30)  NULL,                                  -- e.g. "sun,tue,thu"
  start_time  TIME         NULL,
  end_time    TIME         NULL,
  mode        ENUM('on_campus','online') NOT NULL DEFAULT 'on_campus',
  color       CHAR(7)      NOT NULL DEFAULT '#2474e5',
  url         VARCHAR(200) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_course_code (code),
  CONSTRAINT chk_course_credits CHECK (credits BETWEEN 1 AND 6)
) ENGINE=InnoDB;

INSERT INTO courses (semester, code, name, instructor, credits, assignments, exams, projects, open_tasks, done_tasks, class_days, start_time, end_time, mode, color) VALUES
('Fall 2026', 'COMP3700', 'Web Computing', 'Dr. Ahmed Soleimani', 3, 2, 2, 2, 2, 4, 'sun,tue', '09:00', '10:00', 'on_campus', '#2474e5'),
('Fall 2026', 'COMP3600', 'Intelligent Systems', 'TBA', 3, 1, 3, 1, 2, 3, 'sun,tue', '10:00', '11:00', 'on_campus', '#198754'),
('Fall 2026', 'COMP3205', 'Database Systems', 'TBA', 3, 2, 1, 1, 3, 1, 'sun,tue', '13:00', '14:00', 'on_campus', '#ffc107'),
('Fall 2026', 'MATH2108', 'Calculus II', 'TBA', 4, 4, 3, 0, 2, 5, 'sun,tue,thu', '08:00', '09:00', 'on_campus', '#dc3545'),
('Spring 2027', 'COMP3500', 'Software Engineering', 'TBA', 3, 0, 0, 0, 0, 0, 'mon,wed', '10:00', '11:30', 'on_campus', '#6f42c1'),
('Spring 2027', 'COMP4202', 'Computer Networks', 'TBA', 3, 0, 0, 0, 0, 0, 'sun,tue', '12:00', '13:30', 'online', '#0dcaf0');


-- ---------------------------------------------------------------------
-- 3. EVENTS  (JavaScript object: CalEvent)
-- ---------------------------------------------------------------------
CREATE TABLE events (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title      VARCHAR(100) NOT NULL,
  start_date DATE         NOT NULL,
  end_date   DATE         NOT NULL,                               -- the same as start_date for one day
  type       ENUM('assignment','exam','project','personal','period') NOT NULL,
  PRIMARY KEY (id),
  CONSTRAINT chk_event_dates CHECK (end_date >= start_date)
) ENGINE=InnoDB;

INSERT INTO events (title, start_date, end_date, type) VALUES
('Club fair', '2026-10-01', '2026-10-01', 'personal'),
('Family visit', '2026-10-03', '2026-10-03', 'personal'),
('DB Part I proposal', '2026-10-04', '2026-10-04', 'assignment'),
('Calculus quiz 2', '2026-10-06', '2026-10-06', 'exam'),
('Web Part I due', '2026-10-08', '2026-10-08', 'project'),
('Lab report 3', '2026-10-12', '2026-10-12', 'assignment'),
('AI quiz 2', '2026-10-14', '2026-10-14', 'exam'),
('Game Part I due', '2026-10-15', '2026-10-15', 'project'),
('Gym', '2026-10-17', '2026-10-17', 'personal'),
('Club meeting', '2026-10-18', '2026-10-18', 'personal'),
('Problem set 6', '2026-10-19', '2026-10-19', 'assignment'),
('Gym', '2026-10-20', '2026-10-20', 'personal'),
('AI quiz 3', '2026-10-21', '2026-10-21', 'exam'),
('Read Quran', '2026-10-21', '2026-10-21', 'personal'),
('Web Part II due', '2026-10-26', '2026-10-26', 'project'),
('Midterm exams week', '2026-10-27', '2026-10-29', 'period'),
('Web Part III due', '2026-11-21', '2026-11-21', 'project'),
('Web Part IV due', '2026-12-07', '2026-12-07', 'project'),
('Final exams', '2026-12-15', '2026-12-24', 'period');


-- ---------------------------------------------------------------------
-- 4. USERS  (sign-up, login and profile forms)
--    Every sample user has the password  stm12345  (stored as a hash)
-- ---------------------------------------------------------------------
CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  display_name  VARCHAR(30)  NOT NULL,
  email         VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  university    ENUM('squ','utas','gutech','other') NOT NULL DEFAULT 'squ',
  graduation    CHAR(7)      NULL,                                -- "YYYY-MM"
  study_level   ENUM('foundation','undergraduate','postgraduate') NOT NULL DEFAULT 'undergraduate',
  uses          VARCHAR(100) NULL,                                -- e.g. "courses,exams"
  phone         VARCHAR(20)  NULL,
  major         ENUM('cs','ce','it','other') NOT NULL DEFAULT 'cs',
  bio           VARCHAR(200) NULL,
  photo         VARCHAR(100) NULL,
  reminder_lead ENUM('2h','24h','48h','1w') NOT NULL DEFAULT '24h',
  channels      VARCHAR(60)  NULL,
  notify_about  VARCHAR(60)  NULL,
  quiet_from    TIME         NULL,
  quiet_to      TIME         NULL,
  accent_color  CHAR(7)      NOT NULL DEFAULT '#2474e5',
  week_start    ENUM('sunday','saturday','monday') NOT NULL DEFAULT 'sunday',
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_user_email (email)
) ENGINE=InnoDB;

INSERT INTO users (display_name, email, password_hash, university, graduation, study_level, uses, phone, major, bio, reminder_lead, channels, notify_about, quiet_from, quiet_to, week_start) VALUES
('Hamed', 's145376@student.squ.edu.om', '$2y$10$ezFTCzNAjLQN.4RbvASEbOmq1cpnv77.3DzQYNNYXVtdKmaCyv91G', 'squ', '2028-06', 'undergraduate', 'courses,exams,group_projects', '+968 9123 4567', 'cs', 'Third-year CS student who loves game development', '24h', 'browser,email', 'deadlines,exams', '23:00', '06:30', 'sunday'),
('Abdulrhman', 's143052@student.squ.edu.om', '$2y$10$ezFTCzNAjLQN.4RbvASEbOmq1cpnv77.3DzQYNNYXVtdKmaCyv91G', 'squ', '2027-06', 'undergraduate', 'courses,exams,personal', '+968 9876 5432', 'cs', 'CS student interested in databases', '48h', 'browser', 'deadlines,goals', '23:30', '06:00', 'sunday'),
('Maryam', 'maryam.k@student.squ.edu.om', '$2y$10$ezFTCzNAjLQN.4RbvASEbOmq1cpnv77.3DzQYNNYXVtdKmaCyv91G', 'squ', '2029-01', 'foundation', 'courses,personal', NULL, 'it', NULL, '24h', 'email', 'deadlines', '22:00', '06:00', 'sunday'),
('Salim', 'salim.h@utas.edu.om', '$2y$10$ezFTCzNAjLQN.4RbvASEbOmq1cpnv77.3DzQYNNYXVtdKmaCyv91G', 'utas', '2027-12', 'undergraduate', 'group_projects', '92345678', 'ce', 'Works part-time in a computer shop', '2h', 'sms,email', 'deadlines,exams', '00:00', '07:00', 'saturday'),
('Aisha', 'aisha.r@gutech.edu.om', '$2y$10$ezFTCzNAjLQN.4RbvASEbOmq1cpnv77.3DzQYNNYXVtdKmaCyv91G', 'gutech', '2027-06', 'postgraduate', 'courses,exams,group_projects,personal', NULL, 'other', 'Master student in data science', '1w', 'digest', 'goals', '23:00', '07:00', 'monday');


-- ---------------------------------------------------------------------
-- 5. GOALS  (goals form)
-- ---------------------------------------------------------------------
CREATE TABLE goals (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title          VARCHAR(100) NOT NULL,
  goal_type      ENUM('semester','weekly','habit') NOT NULL DEFAULT 'weekly',
  category       ENUM('academic','religious','wellness','personal') NOT NULL,
  current_value  DECIMAL(6,1) NOT NULL DEFAULT 0,
  target         DECIMAL(6,1) NOT NULL,
  unit           ENUM('hours','tasks','pages','gpa','juz','times') NOT NULL DEFAULT 'hours',
  deadline       DATE         NULL,
  importance     TINYINT UNSIGNED NOT NULL DEFAULT 3,
  reason         VARCHAR(300) NULL,
  show_dashboard BOOLEAN      NOT NULL DEFAULT FALSE,
  weekly_review  BOOLEAN      NOT NULL DEFAULT FALSE,
  PRIMARY KEY (id),
  CONSTRAINT chk_goal_target CHECK (target > 0),
  CONSTRAINT chk_goal_importance CHECK (importance BETWEEN 1 AND 5)
) ENGINE=InnoDB;

INSERT INTO goals (title, goal_type, category, current_value, target, unit, deadline, importance, reason, show_dashboard, weekly_review) VALUES
('Achieve a 3.5 semester GPA', 'semester', 'academic', 3.3, 3.5, 'gpa', '2026-12-31', 5, 'Keep my scholarship', TRUE, TRUE),
('Submit every project on time', 'semester', 'academic', 5, 8, 'tasks', '2026-12-31', 4, NULL, FALSE, TRUE),
('Finish reading the Quran', 'semester', 'religious', 12, 30, 'juz', '2026-12-31', 5, NULL, TRUE, FALSE),
('Study 15 hours', 'weekly', 'academic', 11, 15, 'hours', '2026-10-24', 4, 'Midterms are next week', TRUE, FALSE),
('Solve 5 problem sets', 'weekly', 'academic', 2, 5, 'tasks', '2026-10-24', 3, NULL, TRUE, FALSE),
('Exercise 3 times', 'weekly', 'wellness', 3, 3, 'times', '2026-10-24', 2, 'Stay healthy', TRUE, FALSE);


-- ---------------------------------------------------------------------
-- 6. SEMESTERS  (add-semester form)
-- ---------------------------------------------------------------------
CREATE TABLE semesters (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  term       ENUM('fall','spring','summer') NOT NULL,
  year       SMALLINT UNSIGNED NOT NULL,
  start_date DATE         NOT NULL,
  end_date   DATE         NOT NULL,
  notes      VARCHAR(300) NULL,
  is_active  BOOLEAN      NOT NULL DEFAULT FALSE,
  PRIMARY KEY (id),
  UNIQUE KEY uq_term_year (term, year),
  CONSTRAINT chk_semester_year CHECK (year BETWEEN 2020 AND 2040),
  CONSTRAINT chk_semester_dates CHECK (end_date > start_date)
) ENGINE=InnoDB;

INSERT INTO semesters (term, year, start_date, end_date, notes, is_active) VALUES
('fall', 2025, '2025-09-07', '2025-12-25', 'First semester at SQU', FALSE),
('spring', 2026, '2026-01-18', '2026-05-21', NULL, FALSE),
('summer', 2026, '2026-06-07', '2026-07-23', 'Only one course', FALSE),
('fall', 2026, '2026-09-06', '2026-12-24', 'Final exams start on 15 December', TRUE),
('spring', 2027, '2027-01-17', '2027-05-20', 'Final exams start on 9 May', FALSE);


-- ---------------------------------------------------------------------
-- 7. FEEDBACK  (questionnaire form)
-- ---------------------------------------------------------------------
CREATE TABLE feedback (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name   VARCHAR(80)  NOT NULL,
  email       VARCHAR(100) NOT NULL,
  phone       VARCHAR(20)  NOT NULL,
  student_id  CHAR(6)      NOT NULL,
  study_level ENUM('foundation','undergraduate','postgraduate') NOT NULL,
  rating      TINYINT UNSIGNED NOT NULL,
  features    VARCHAR(60)  NOT NULL,                              -- e.g. "dashboard,calendar"
  ease        TINYINT UNSIGNED NOT NULL DEFAULT 5,
  recommend   BOOLEAN      NOT NULL DEFAULT FALSE,
  comments    TEXT         NOT NULL,
  sent_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT chk_fb_rating CHECK (rating BETWEEN 1 AND 5),
  CONSTRAINT chk_fb_ease CHECK (ease BETWEEN 1 AND 10)
) ENGINE=InnoDB;

INSERT INTO feedback (full_name, email, phone, student_id, study_level, rating, features, ease, recommend, comments, sent_at) VALUES
('Hamed Al-Shekaili', 's145376@student.squ.edu.om', '+968 9123 4567', '145376', 'undergraduate', 5, 'dashboard,calendar,courses', 9, TRUE, 'The dashboard shows everything I need for the week in one place.', '2026-11-20 18:30:00'),
('Abdulrhman Al-Degheishi', 's143052@student.squ.edu.om', '+968 9876 5432', '143052', 'undergraduate', 4, 'dashboard,courses', 8, TRUE, 'Adding tasks is fast and the colours make the priorities clear.', '2026-11-21 09:10:00'),
('Maryam Al-Kindi', 'maryam.k@student.squ.edu.om', '91112233', '150021', 'foundation', 4, 'calendar,goals', 7, TRUE, 'I like the calendar view but I want a dark mode later please.', '2026-11-22 20:45:00'),
('Salim Al-Hinai', 'salim.h@utas.edu.om', '+968 7222 3344', '139870', 'undergraduate', 3, 'courses', 6, FALSE, 'Useful site but I would like reminders by SMS on my phone.', '2026-11-24 14:05:00'),
('Aisha Al-Rawahi', 'aisha.r@gutech.edu.om', '99887766', '120455', 'postgraduate', 5, 'dashboard,calendar,courses,goals', 10, TRUE, 'The goals page keeps me motivated during the long research weeks.', '2026-11-25 11:20:00');


-- ---------------------------------------------------------------------
-- 8. MESSAGES  (contact form)
-- ---------------------------------------------------------------------
CREATE TABLE messages (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name       VARCHAR(60)  NOT NULL,
  email      VARCHAR(100) NOT NULL,
  subject    ENUM('general','technical','feature','privacy') NOT NULL DEFAULT 'general',
  reply_by   ENUM('email','none') NOT NULL DEFAULT 'email',
  message    TEXT         NOT NULL,
  newsletter BOOLEAN      NOT NULL DEFAULT FALSE,
  sent_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

INSERT INTO messages (name, email, subject, reply_by, message, newsletter, sent_at) VALUES
('Maryam', 'maryam.k@student.squ.edu.om', 'feature', 'email', 'Can you add a dark mode to the dashboard?', TRUE, '2026-11-10 10:00:00'),
('Salim', 'salim.h@utas.edu.om', 'technical', 'email', 'The calendar did not open on my old phone browser.', FALSE, '2026-11-12 16:20:00'),
('Aisha', 'aisha.r@gutech.edu.om', 'general', 'none', 'Thank you for the useful website, it helps me a lot.', TRUE, '2026-11-15 08:45:00'),
('Khalid', 'khalid.b@student.squ.edu.om', 'privacy', 'email', 'Who can see the tasks that I add to STM?', FALSE, '2026-11-18 21:10:00'),
('Huda', 'huda.s@student.squ.edu.om', 'feature', 'email', 'Please add a reminder by e-mail one day before exams.', TRUE, '2026-11-26 13:30:00');


-- ---------------------------------------------------------------------
-- 9. STUDY_PLANS  (study-hours calculator form)
-- ---------------------------------------------------------------------
CREATE TABLE study_plans (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  credits     TINYINT UNSIGNED NOT NULL,
  assignments TINYINT UNSIGNED NOT NULL,
  exams       TINYINT UNSIGNED NOT NULL,
  difficulty  ENUM('easy','medium','hard') NOT NULL DEFAULT 'medium',
  available   TINYINT UNSIGNED NOT NULL,
  study_days  TINYINT UNSIGNED NOT NULL DEFAULT 5,
  has_project BOOLEAN      NOT NULL DEFAULT FALSE,
  total_hours DECIMAL(5,1) NOT NULL,
  per_day     DECIMAL(4,1) NOT NULL,
  result      VARCHAR(30)  NOT NULL,
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT chk_plan_credits CHECK (credits BETWEEN 1 AND 21),
  CONSTRAINT chk_plan_days CHECK (study_days BETWEEN 5 AND 7)
) ENGINE=InnoDB;

INSERT INTO study_plans (credits, assignments, exams, difficulty, available, study_days, has_project, total_hours, per_day, result, created_at) VALUES
(13, 3, 1, 'medium', 25, 5, FALSE, 34.5, 6.9, 'Overloaded week', '2026-11-01 19:00:00'),
(13, 1, 0, 'easy', 35, 6, FALSE, 24.8, 4.1, 'Light week', '2026-11-08 18:30:00'),
(16, 4, 2, 'hard', 45, 7, TRUE, 62.4, 8.9, 'Overloaded week', '2026-11-15 20:15:00'),
(12, 2, 1, 'medium', 40, 5, TRUE, 35.0, 7.0, 'Busy but possible', '2026-11-22 17:45:00'),
(9, 2, 0, 'easy', 30, 5, FALSE, 18.9, 3.8, 'Light week', '2026-11-29 21:00:00');
