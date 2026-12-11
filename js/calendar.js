/* =====================================================================
   calendar.js  –  Calendar page (pages/calendar.html)

   This file makes the "View" form work. It:
   1. Defines the object type "CalEvent" (constructor function).
   2. Keeps all events in an array called "calEvents".
   3. Draws the MONTH view: one table row per week, Sunday to Saturday.
   4. Draws the WEEK view: only the row of the chosen week.
   5. Draws the DAY view: a list of the events of one day, with
      "Previous day" and "Next day" buttons.
   6. Changes the heading to match the view ("November 2026",
      "Week of 18 October 2026", "Wednesday 21 October 2026").

   Only Bootstrap classes are used. Parts of the page are hidden and
   shown with the class "d-none". No style is written by JavaScript.

   Part 4: the green button "List events from database" sends the same
   form to php/calendar_events.php, which reads the events table in MySQL.
   ===================================================================== */


/* ---------------------------------------------------------------------
   1. OBJECT TYPE
   title   = text shown in the calendar
   date    = first day, "YYYY-MM-DD"
   type    = assignment, exam, project, personal or period
   endDate = last day (only for a period of several days, e.g. exams week)
   --------------------------------------------------------------------- */
function CalEvent(title, date, type, endDate) {
  this.title = title;
  this.date = date;
  this.type = type;
  this.endDate = (endDate === undefined) ? date : endDate;   // one-day event: end = start
}


/* ---------------------------------------------------------------------
   2. ARRAY OF OBJECTS – the sample events of October 2026
   Other months have no events yet, so they show an empty grid.
   --------------------------------------------------------------------- */
var calEvents = [
  new CalEvent('Club fair', '2026-10-01', 'personal'),
  new CalEvent('Family visit', '2026-10-03', 'personal'),
  new CalEvent('DB Part I proposal', '2026-10-04', 'assignment'),
  new CalEvent('Calculus quiz 2', '2026-10-06', 'exam'),
  new CalEvent('Web Part I due', '2026-10-08', 'project'),
  new CalEvent('Lab report 3', '2026-10-12', 'assignment'),
  new CalEvent('AI quiz 2', '2026-10-14', 'exam'),
  new CalEvent('Game Part I due', '2026-10-15', 'project'),
  new CalEvent('Gym', '2026-10-17', 'personal'),
  new CalEvent('Club meeting', '2026-10-18', 'personal'),
  new CalEvent('Problem set 6', '2026-10-19', 'assignment'),
  new CalEvent('Gym', '2026-10-20', 'personal'),
  new CalEvent('AI quiz 3', '2026-10-21', 'exam'),
  new CalEvent('Read Quran', '2026-10-21', 'personal'),
  new CalEvent('Web Part II due', '2026-10-26', 'project'),
  new CalEvent('Midterm exams week', '2026-10-27', 'period', '2026-10-29')
];

// The demo "today" – the same day as on the dashboard
var CAL_TODAY = new Date(2026, 9, 21);

// Bootstrap colour for every type of event (the same as the legend)
var typeColors = {
  assignment: 'primary',
  exam: 'danger',
  project: 'dark',
  personal: 'success',
  period: 'warning'
};

var fullMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July',
  'August', 'September', 'October', 'November', 'December'];
var dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

// The day that the Day view shows (changed by the Previous / Next buttons)
var currentDay = new Date(CAL_TODAY.getTime());


/* ---------------------------------------------------------------------
   Small helper functions
   --------------------------------------------------------------------- */

// Date object -> "YYYY-MM-DD" (the same format as the events)
function toIso(date) {
  var month = String(date.getMonth() + 1).padStart(2, '0');
  var day = String(date.getDate()).padStart(2, '0');
  return date.getFullYear() + '-' + month + '-' + day;
}

// Date object -> "21 October 2026"
function longDate(date) {
  return date.getDate() + ' ' + fullMonths[date.getMonth()] + ' ' + date.getFullYear();
}

// Return a new array with the events of one day (also periods that cover that day)
function eventsOn(date) {
  var iso = toIso(date);
  var list = [];
  for (var i = 0; i < calEvents.length; i++) {
    // ISO dates can be compared as text: "2026-10-27" <= "2026-10-28"
    if (calEvents[i].date <= iso && iso <= calEvents[i].endDate) {
      list.push(calEvents[i]);
    }
  }
  return list;
}

// Build one table cell (td) for one day
//   date       = the day
//   otherMonth = true if the day is not in the month that is shown
function makeDayCell(date, otherMonth) {
  var cell = document.createElement('td');
  var dayEvents = eventsOn(date);
  var isToday = date.getTime() === CAL_TODAY.getTime();
  var weekend = date.getDay() === 5 || date.getDay() === 6;    // Friday or Saturday

  // background colour with Bootstrap table classes
  if (isToday) {
    cell.className = 'table-info';
  } else if (otherMonth) {
    cell.className = 'table-light text-muted';
  } else if (weekend) {
    cell.className = 'table-light';
  }

  // the day number (and "Today")
  var number = document.createElement('span');
  number.className = 'fw-semibold small';
  number.textContent = date.getDate() + (isToday ? ' · Today' : '');
  cell.appendChild(number);

  // one coloured badge for each event
  for (var i = 0; i < dayEvents.length; i++) {
    var badge = document.createElement('span');
    badge.className = 'badge text-bg-' + typeColors[dayEvents[i].type] + ' d-block text-start text-wrap mt-1';
    badge.textContent = dayEvents[i].title;
    cell.appendChild(badge);
  }
  return cell;
}

// Build one row (tr) of 7 days that starts on the Sunday "start"
function makeWeekRow(start, month) {
  var row = document.createElement('tr');
  for (var d = 0; d < 7; d++) {
    var day = new Date(start.getFullYear(), start.getMonth(), start.getDate() + d);
    row.appendChild(makeDayCell(day, day.getMonth() !== month));
  }
  return row;
}

// Count the events between two dates (for the line under the table)
function countEvents(first, last) {
  var count = 0;
  for (var i = 0; i < calEvents.length; i++) {
    if (calEvents[i].date <= toIso(last) && calEvents[i].endDate >= toIso(first)) {
      count++;
    }
  }
  return count;
}

// Show the grid (month / week) or the day list. d-none hides an element.
function showPart(part) {
  document.getElementById('gridView').classList.toggle('d-none', part !== 'grid');
  document.getElementById('dayView').classList.toggle('d-none', part !== 'day');
}


/* ---------------------------------------------------------------------
   3. MONTH VIEW
   year, month = the month to draw (month 0 = January)
   The first row starts on the Sunday before (or on) the 1st day.
   Days of the month before / after are shown in grey.
   --------------------------------------------------------------------- */
function drawMonth(year, month) {
  var body = document.getElementById('calBody');
  body.innerHTML = '';

  var first = new Date(year, month, 1);
  var last = new Date(year, month + 1, 0);           // day 0 of next month = last day of this month
  var start = new Date(year, month, 1 - first.getDay());   // go back to Sunday

  // add rows until the row start is after the last day of the month
  while (start <= last) {
    body.appendChild(makeWeekRow(start, month));
    start = new Date(start.getFullYear(), start.getMonth(), start.getDate() + 7);
  }

  var title = fullMonths[month] + ' ' + year;
  document.getElementById('calTitle').textContent = title;
  document.getElementById('calCaption').textContent = 'Calendar for ' + title;
  document.getElementById('calFoot').textContent =
    countEvents(first, last) + ' event(s) this month · ' + last.getDate() + ' days';
  showPart('grid');
}


/* ---------------------------------------------------------------------
   4. WEEK VIEW
   The week box gives text like "2026-W43" (ISO week: Monday to Sunday).
   We find the Monday of that week and go back one day to the Sunday,
   because our calendar rows start on Sunday.
   --------------------------------------------------------------------- */
function sundayOfWeek(weekText) {
  var year = Number(weekText.substring(0, 4));
  var week = Number(weekText.substring(6));
  // 4 January is always in week 1. (getDay() + 6) % 7 = days since Monday.
  var jan4 = new Date(year, 0, 4);
  var mondayWeek1 = 4 - ((jan4.getDay() + 6) % 7);     // day number in January (can be 0 or less = December)
  // Monday of the chosen week, minus 1 day = the Sunday before it.
  // JavaScript moves day numbers that are too small or too big into the right month.
  return new Date(year, 0, mondayWeek1 + (week - 1) * 7 - 1);
}

function drawWeek(weekText) {
  var start = sundayOfWeek(weekText);
  var end = new Date(start.getFullYear(), start.getMonth(), start.getDate() + 6);
  var body = document.getElementById('calBody');
  body.innerHTML = '';
  body.appendChild(makeWeekRow(start, -1));          // -1: no day is grey

  var title = 'Week of ' + longDate(start);
  document.getElementById('calTitle').textContent = title;
  document.getElementById('calCaption').textContent = title + ' (Sunday to Saturday)';
  document.getElementById('calFoot').textContent = countEvents(start, end) + ' event(s) this week';
  showPart('grid');
}


/* ---------------------------------------------------------------------
   5. DAY VIEW
   --------------------------------------------------------------------- */
function drawDay() {
  var list = document.getElementById('dayList');
  list.innerHTML = '';
  var dayEvents = eventsOn(currentDay);

  for (var i = 0; i < dayEvents.length; i++) {
    var item = document.createElement('li');
    item.className = 'list-group-item d-flex justify-content-between align-items-center';
    item.textContent = dayEvents[i].title;
    var badge = document.createElement('span');
    badge.className = 'badge text-bg-' + typeColors[dayEvents[i].type];
    badge.textContent = dayEvents[i].type;
    item.appendChild(badge);
    list.appendChild(item);
  }

  if (dayEvents.length === 0) {
    var empty = document.createElement('li');
    empty.className = 'list-group-item text-muted';
    empty.textContent = 'No events on this day.';
    list.appendChild(empty);
  }

  document.getElementById('calTitle').textContent =
    dayNames[currentDay.getDay()] + ' ' + longDate(currentDay);
  showPart('day');
}

// Previous / Next day buttons: move one day and draw again
function moveDay(step) {
  currentDay = new Date(currentDay.getFullYear(), currentDay.getMonth(), currentDay.getDate() + step);
  drawDay();
}
document.getElementById('prevDayButton').addEventListener('click', function () { moveDay(-1); });
document.getElementById('nextDayButton').addEventListener('click', function () { moveDay(1); });


/* ---------------------------------------------------------------------
   6. THE "SHOW" BUTTON: read the form and draw the chosen view
   --------------------------------------------------------------------- */
var viewForm = document.getElementById('calendarViewForm');

function showView() {
  if (!viewForm.checkValidity()) {                // a month or week box is empty
    viewForm.classList.add('was-validated');      // Bootstrap shows the red messages
    return;
  }
  var view = viewForm.querySelector('input[name="cal_view"]:checked').value;
  var monthText = document.getElementById('cal_month').value;     // "2026-11"
  var year = Number(monthText.substring(0, 4));
  var month = Number(monthText.substring(5)) - 1;

  if (view === 'month') {
    drawMonth(year, month);
  } else if (view === 'week') {
    drawWeek(document.getElementById('cal_week').value);
  } else {
    // Day view: today if it is in the chosen month, otherwise the 1st day of the month
    if (CAL_TODAY.getFullYear() === year && CAL_TODAY.getMonth() === month) {
      currentDay = new Date(CAL_TODAY.getTime());
    } else {
      currentDay = new Date(year, month, 1);
    }
    drawDay();
  }
}

document.getElementById('calShowButton').addEventListener('click', showView);

// START: draw the month of the form (October 2026) when the page opens
showView();
