/* =====================================================================
   toast.js  –  Short messages that appear in a corner and disappear
   (used by index.html and pages/courses.html)

   showToast(text, color)
     text  = the message, for example 'The task "Lab 4" was added.'
     color = a Bootstrap colour name: success, danger, warning, info ...
             (optional, the default is "success" = green)

   How it works
   1. A new <div class="toast ..."> is built with the text and a close
      button. Only Bootstrap classes are used, no CSS.
   2. It is put inside the empty container #toastBox (bottom-right
      corner of the page, made with position-fixed bottom-0 end-0).
   3. Bootstrap shows it and hides it again after 3 seconds.
   4. When it is hidden, the element is removed from the page, so the
      page does not fill up with old messages.
   ===================================================================== */

function showToast(text, color) {
  if (color === undefined) {
    color = 'success';
  }

  // 1. the outer box of the toast
  var toast = document.createElement('div');
  toast.className = 'toast align-items-center text-bg-' + color + ' border-0';
  toast.setAttribute('role', 'status');
  toast.setAttribute('aria-live', 'polite');
  toast.setAttribute('aria-atomic', 'true');

  // a flex row: the text on the left, the close button on the right
  var row = document.createElement('div');
  row.className = 'd-flex';

  var body = document.createElement('div');
  body.className = 'toast-body';
  body.textContent = text;                 // textContent is safe: no HTML is run

  var close = document.createElement('button');
  close.type = 'button';
  close.className = 'btn-close btn-close-white me-2 m-auto';
  close.setAttribute('data-bs-dismiss', 'toast');
  close.setAttribute('aria-label', 'Close');

  row.appendChild(body);
  row.appendChild(close);
  toast.appendChild(row);

  // 2. put it in the corner container
  document.getElementById('toastBox').appendChild(toast);

  // 4. remove it from the page when Bootstrap has hidden it
  toast.addEventListener('hidden.bs.toast', function () {
    toast.remove();
  });

  // 3. show it for 3000 milliseconds (3 seconds)
  new bootstrap.Toast(toast, { delay: 3000 }).show();
}
