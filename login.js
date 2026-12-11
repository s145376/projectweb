/* =====================================================================
   login.js  –  Login / Sign up page (pages/login.html)

   The two forms are inside two Bootstrap "collapse" blocks that share
   the class "multi-collapse". The buttons "Create an account" and
   "Log in" toggle both blocks at once, so one form hides and the other
   one shows. Bootstrap does this without any JavaScript.

   This file only adds three small extras:
   1. If the address ends with #signup (links on the About Us page),
      the sign-up form is shown first.
   2. When a form is hidden, it is reset, so old red messages are gone
      when the user comes back to it.
   3. When a form is shown, the cursor is put in its first box.
   ===================================================================== */

var loginPane = document.getElementById('loginPane');
var signupPane = document.getElementById('signupPane');

// 1. Open the sign-up view when the link was "login.html#signup"
if (window.location.hash === '#signup') {
  loginPane.classList.remove('show');    // hide the login block
  signupPane.classList.add('show');      // show the sign-up block
}

// 2. Reset a form after its block is hidden ("hidden.bs.collapse" is a Bootstrap event)
function resetPane(pane) {
  var form = pane.querySelector('form');
  form.reset();                                   // empty the boxes
  form.classList.remove('was-validated');         // remove Bootstrap colours
  var marked = form.querySelectorAll('.is-invalid, .is-valid');
  for (var i = 0; i < marked.length; i++) {
    marked[i].classList.remove('is-invalid', 'is-valid');   // remove colours set by formcheck.js
  }
  var messages = form.querySelectorAll('.text-danger, .alert');
  for (var j = 0; j < messages.length; j++) {
    messages[j].classList.add('d-none');          // hide group messages and the summary box
  }
}

// 3. Put the cursor in the first text box after a block is shown
function focusPane(pane) {
  pane.querySelector('input:not([type="hidden"])').focus();
}

loginPane.addEventListener('hidden.bs.collapse', function () { resetPane(loginPane); });
signupPane.addEventListener('hidden.bs.collapse', function () { resetPane(signupPane); });
loginPane.addEventListener('shown.bs.collapse', function () { focusPane(loginPane); });
signupPane.addEventListener('shown.bs.collapse', function () { focusPane(signupPane); });
