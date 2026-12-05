// Small UI enhancement: highlights the current page in the navigation and
// shows when the page was loaded. Uses only safe DOM APIs.
document.addEventListener('DOMContentLoaded', function () {
  var current = window.location.pathname;
  document.querySelectorAll('nav a').forEach(function (link) {
    if (link.pathname === current) {
      link.classList.add('active');
    }
  });
  var stamp = document.createElement('p');
  stamp.className = 'loaded-at';
  stamp.textContent = new Date().toLocaleTimeString();
  document.body.appendChild(stamp);
});
