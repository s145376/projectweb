/* =====================================================================
   formcheck.js  –  Part 4: JavaScript validation of the two biggest forms

   The two forms with the most fields are:
     - the Sign-up form   (pages/login.html)   -> validateSignupForm()
     - the Profile form   (pages/profile.html) -> validateProfileForm()

   Each function checks EVERY field of its form before the form is sent
   to the PHP page on the server. It uses four kinds of checks:
     (a) required fields       – the box must not be empty
     (b) regular expressions   – e-mail, name, phone, password, file name
     (c) length and range      – min / max number of characters, dates
     (d) logical checks        – two passwords must match, quiet hours
                                 must be different, a new password needs
                                 the current one, and so on

   If a field is wrong, the red message is written in the element just
   under that field (Bootstrap class "invalid-feedback" + "is-invalid").
   A red box above the buttons also says how many fields are wrong.
   Only when the function returns true is the form sent to PHP.
   ===================================================================== */


/* ---------------------------------------------------------------------
   REGULAR EXPRESSIONS
   --------------------------------------------------------------------- */

// Display name: 2 to 30 letters (English or Arabic); spaces, dots, hyphens allowed inside
var displayNamePattern = /^[A-Za-z\u0621-\u064A][A-Za-z\u0621-\u064A .'-]{0,28}[A-Za-z\u0621-\u064A.]$/;

// E-mail: name@domain.ext  (no spaces, one @, at least one dot after the @)
var mailPattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}$/;

// Password: 8 to 30 characters, at least one letter (?=.*[A-Za-z]) and one digit (?=.*\d)
var passwordPattern = /^(?=.*[A-Za-z])(?=.*\d).{8,30}$/;

// Oman mobile: optional +968 / 00968, then 8 digits that start with 7 or 9
var omanPhonePattern = /^(\+968|00968)?[ -]?[79]\d{3}[ -]?\d{4}$/;

// Picture file name: must end with .jpg .jpeg .png .gif or .svg (i = ignore upper/lower case)
var picturePattern = /\.(jpe?g|png|gif|svg)$/i;


/* ---------------------------------------------------------------------
   HELPER FUNCTIONS (used by both validation functions)
   --------------------------------------------------------------------- */

// Mark a box as correct (green) or wrong (red) and write its message.
// The message element has the id: box id + "_msg".
function markBox(box, message) {
  var messageBox = document.getElementById(box.id + '_msg');
  box.classList.remove('is-valid', 'is-invalid');
  if (message === '') {
    box.classList.add('is-valid');
    messageBox.textContent = '';
    return true;
  }
  box.classList.add('is-invalid');
  messageBox.textContent = message;
  return false;
}

// Show or hide the red message under a group of radio buttons / check boxes
function markGroup(messageId, message) {
  var messageBox = document.getElementById(messageId);
  messageBox.textContent = message;
  if (message === '') {
    messageBox.classList.add('d-none');
    return true;
  }
  messageBox.classList.remove('d-none');
  return false;
}

// Count the ticked check boxes that have this name
function countTicked(form, name) {
  return form.querySelectorAll('input[name="' + name + '"]:checked').length;
}

// Show the summary box: how many fields are wrong (0 = hide the box)
function showSummary(boxId, wrong) {
  var box = document.getElementById(boxId);
  if (wrong === 0) {
    box.classList.add('d-none');
  } else {
    box.textContent = 'Please correct the ' + wrong + ' field(s) marked in red, then send the form again.';
    box.classList.remove('d-none');
  }
}


/* =====================================================================
   FUNCTION 1: validateSignupForm(form)
   Returns true if every field of the sign-up form is correct.
   ===================================================================== */
function validateSignupForm(form) {
  var results = [];   // one true / false for every field
  var message;

  // 1. Display name: required + regular expression + length (2–30)
  var name = form.elements['signup_name'].value.trim();
  if (name === '') {
    message = 'Please enter a display name.';
  } else if (name.length < 2 || name.length > 30) {
    message = 'The display name must have 2 to 30 characters (you typed ' + name.length + ').';
  } else if (!displayNamePattern.test(name)) {
    message = 'Use letters only (spaces, dots and hyphens are allowed inside), e.g. Hamed.';
  } else {
    message = '';
  }
  results.push(markBox(form.elements['signup_name'], message));

  // 2. E-mail: required + regular expression
  var email = form.elements['signup_email'].value.trim();
  if (email === '') {
    message = 'Please enter your e-mail address.';
  } else if (!mailPattern.test(email)) {
    message = 'This is not a valid e-mail address, e.g. s145376@student.squ.edu.om.';
  } else {
    message = '';
  }
  results.push(markBox(form.elements['signup_email'], message));

  // 3. Password: required + regular expression (8–30 characters, a letter and a digit)
  var password = form.elements['signup_password'].value;
  if (password === '') {
    message = 'Please choose a password.';
  } else if (password.length < 8 || password.length > 30) {
    message = 'The password must have 8 to 30 characters (you typed ' + password.length + ').';
  } else if (!passwordPattern.test(password)) {
    message = 'The password needs at least one letter and one digit.';
  } else {
    message = '';
  }
  results.push(markBox(form.elements['signup_password'], message));

  // 4. Confirm password: LOGICAL check – must be the same as the first password
  var password2 = form.elements['signup_password_confirm'].value;
  if (password2 === '') {
    message = 'Please type the password again.';
  } else if (password2 !== password) {
    message = 'The two passwords are different.';
  } else {
    message = '';
  }
  results.push(markBox(form.elements['signup_password_confirm'], message));

  // 5. University: a choice is required
  message = (form.elements['signup_university'].value === '') ? 'Please choose your university.' : '';
  results.push(markBox(form.elements['signup_university'], message));

  // 6. Expected graduation: required + RANGE (from Dec 2026 until Dec 2032)
  var graduation = form.elements['signup_graduation'].value;   // "YYYY-MM"
  if (graduation === '') {
    message = 'Please choose the month you expect to graduate.';
  } else if (graduation < '2026-12' || graduation > '2032-12') {
    message = 'The graduation month must be between December 2026 and December 2032.';
  } else {
    message = '';
  }
  results.push(markBox(form.elements['signup_graduation'], message));

  // 7. Study level: one radio button must be chosen
  message = (countTicked(form, 'signup_level') === 0) ? 'Please choose your study level.' : '';
  results.push(markGroup('signup_level_msg', message));

  // 8. "I will use STM for": at least one check box
  message = (countTicked(form, 'signup_use[]') === 0) ? 'Please tick at least one thing you will use STM for.' : '';
  results.push(markGroup('signup_use_msg', message));

  // 9. Terms: LOGICAL check – the box must be ticked
  message = form.elements['signup_terms'].checked ? '' : 'You must agree to the terms before creating an account.';
  results.push(markGroup('signup_terms_msg', message));

  // Count the wrong fields (false values) and show the summary
  var wrong = 0;
  for (var i = 0; i < results.length; i++) {
    if (results[i] === false) {
      wrong++;
    }
  }
  showSummary('signupSummary', wrong);
  return wrong === 0;
}


/* =====================================================================
   FUNCTION 2: validateProfileForm(form)
   Returns true if every field of the profile form is correct.
   ===================================================================== */
function validateProfileForm(form) {
  var results = [];
  var message;

  // 1. Display name: required + length + regular expression
  var name = form.elements['display_name'].value.trim();
  if (name === '') {
    message = 'Please enter a display name.';
  } else if (name.length < 2 || name.length > 30) {
    message = 'The display name must have 2 to 30 characters.';
  } else if (!displayNamePattern.test(name)) {
    message = 'Use letters only, e.g. Hamed.';
  } else {
    message = '';
  }
  results.push(markBox(form.elements['display_name'], message));

  // 2. E-mail: required + regular expression
  var email = form.elements['profile_email'].value.trim();
  if (email === '') {
    message = 'Please enter your e-mail address.';
  } else if (!mailPattern.test(email)) {
    message = 'This is not a valid e-mail address.';
  } else {
    message = '';
  }
  results.push(markBox(form.elements['profile_email'], message));

  // 3. Mobile: optional, but if it is filled it must be an Omani number.
  //    LOGICAL: if "SMS" is chosen in the channels list, the number is required.
  var phone = form.elements['profile_phone'].value.trim();
  var channels = form.elements['notify_channels[]'];
  var smsChosen = channels.querySelector('option[value="sms"]').selected;
  if (phone === '' && smsChosen) {
    message = 'You chose SMS alerts, so please enter your mobile number.';
  } else if (phone !== '' && !omanPhonePattern.test(phone)) {
    message = 'Enter an Omani mobile number: 8 digits that start with 7 or 9, e.g. +968 9123 4567.';
  } else {
    message = '';
  }
  results.push(markBox(form.elements['profile_phone'], message));

  // 4. Profile picture: optional, but the file name must end with a picture type
  var photo = form.elements['profile_photo'].value;     // e.g. "C:\fakepath\me.png"
  message = (photo !== '' && !picturePattern.test(photo)) ?
    'Please choose a picture file (.jpg, .png, .gif or .svg).' : '';
  results.push(markBox(form.elements['profile_photo'], message));

  // 5. Bio: LENGTH – at most 200 characters
  var bio = form.elements['profile_bio'].value.trim();
  message = (bio.length > 200) ? 'The bio is too long: ' + bio.length + ' of 200 characters.' : '';
  results.push(markBox(form.elements['profile_bio'], message));

  // 6. Reminder time: one radio button must be chosen
  message = (countTicked(form, 'reminder_lead') === 0) ? 'Please choose when to be reminded.' : '';
  results.push(markGroup('reminder_lead_msg', message));

  // 7. Channels: at least one option of the multiple select box
  message = (channels.selectedOptions.length === 0) ? 'Choose at least one channel.' : '';
  results.push(markBox(channels, message));

  // 8. Notify me about: at least one check box must be ticked
  message = (countTicked(form, 'notify_about[]') === 0) ? 'Tick at least one thing to be notified about.' : '';
  results.push(markGroup('notify_about_msg', message));

  // 9 + 10. Quiet hours: both required, and LOGICAL – they must be different
  var quietFrom = form.elements['quiet_from'].value;
  var quietTo = form.elements['quiet_to'].value;
  results.push(markBox(form.elements['quiet_from'], quietFrom === '' ? 'Please choose a time.' : ''));
  if (quietTo === '') {
    message = 'Please choose a time.';
  } else if (quietTo === quietFrom) {
    message = 'The end of the quiet hours must be different from the start.';
  } else {
    message = '';
  }
  results.push(markBox(form.elements['quiet_to'], message));

  // 11. Current password: REQUIRED to save any change (it is checked again by PHP)
  var current = form.elements['current_password'].value;
  message = (current === '') ? 'Please enter your current password to save the changes.' : '';
  results.push(markBox(form.elements['current_password'], message));

  // 12. New password: optional; if typed it needs the pattern and must not equal the old one
  var newPassword = form.elements['new_password'].value;
  if (newPassword === '') {
    message = '';
  } else if (!passwordPattern.test(newPassword)) {
    message = 'The new password needs 8 to 30 characters with a letter and a digit.';
  } else if (newPassword === current) {
    message = 'The new password must be different from the current one.';
  } else {
    message = '';
  }
  results.push(markBox(form.elements['new_password'], message));

  // 13. Repeat new password: LOGICAL – must match the new password
  var newPassword2 = form.elements['new_password_confirm'].value;
  message = (newPassword2 !== newPassword) ? 'This must be the same as the new password.' : '';
  results.push(markBox(form.elements['new_password_confirm'], message));

  var wrong = 0;
  for (var i = 0; i < results.length; i++) {
    if (results[i] === false) {
      wrong++;
    }
  }
  showSummary('profileSummary', wrong);
  return wrong === 0;
}


/* ---------------------------------------------------------------------
   CONNECT THE FUNCTIONS TO THE FORMS
   On "submit": run the function. If it returns false, stop the form
   (event.preventDefault()) so nothing is sent to the server.
   After the first try, the form is checked again every time the user
   types or changes something, so the red messages disappear at once.
   --------------------------------------------------------------------- */
function connectForm(formId, checkFunction, summaryId) {
  var form = document.getElementById(formId);
  if (form === null) {
    return;                                 // this page does not have this form
  }
  var tried = false;

  form.addEventListener('submit', function (event) {
    tried = true;
    if (!checkFunction(form)) {
      event.preventDefault();               // wrong data: do not send to PHP
    }
  });

  function checkAgain() {
    if (tried) {
      checkFunction(form);
    }
  }
  form.addEventListener('input', checkAgain);
  form.addEventListener('change', checkAgain);

  // "Clear" / "Undo" button: remove every colour and message
  form.addEventListener('reset', function () {
    tried = false;
    var marked = form.querySelectorAll('.is-valid, .is-invalid');
    for (var i = 0; i < marked.length; i++) {
      marked[i].classList.remove('is-valid', 'is-invalid');
    }
    var groups = form.querySelectorAll('.text-danger');
    for (var j = 0; j < groups.length; j++) {
      groups[j].classList.add('d-none');
    }
    document.getElementById(summaryId).classList.add('d-none');
  });
}

connectForm('signupForm', validateSignupForm, 'signupSummary');
connectForm('profileForm', validateProfileForm, 'profileSummary');
