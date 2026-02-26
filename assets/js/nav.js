// ─── NAV ACTIVE STATE ───
(function () {
  var raw = window.location.pathname.split('/').pop();
  var path = (raw === '' || raw === '/') ? 'index.html' : raw;

  document.querySelectorAll('.nav-links a:not(.nav-cta)').forEach(function (link) {
    var href = link.getAttribute('href');
    if (!href) return;
    var hrefFile = href.split('/').pop().split('?')[0].split('#')[0];
    if (hrefFile === path) link.classList.add('active');
  });
})();

// ─── HAMBURGER MENU ───
(function () {
  var nav = document.querySelector('nav');
  if (!nav) return;

  // Create hamburger button with two SVG icons (menu + close)
  var btn = document.createElement('button');
  btn.className = 'nav-hamburger';
  btn.setAttribute('aria-label', 'Apri menu');
  btn.setAttribute('aria-expanded', 'false');
  btn.innerHTML =
    '<svg class="icon-menu" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">' +
      '<line x1="3" y1="6" x2="21" y2="6"/>' +
      '<line x1="3" y1="12" x2="21" y2="12"/>' +
      '<line x1="3" y1="18" x2="21" y2="18"/>' +
    '</svg>' +
    '<svg class="icon-close" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">' +
      '<line x1="4" y1="4" x2="20" y2="20"/>' +
      '<line x1="20" y1="4" x2="4" y2="20"/>' +
    '</svg>';
  nav.appendChild(btn);

  // Create mobile overlay
  var overlay = document.createElement('div');
  overlay.className = 'nav-mobile-overlay';

  // Close button inside overlay
  var closeBtn = document.createElement('button');
  closeBtn.className = 'nav-overlay-close';
  closeBtn.setAttribute('aria-label', 'Chiudi menu');
  closeBtn.innerHTML =
    '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">' +
      '<line x1="4" y1="4" x2="20" y2="20"/>' +
      '<line x1="20" y1="4" x2="4" y2="20"/>' +
    '</svg>';
  closeBtn.addEventListener('click', function () {
    overlay.classList.remove('open');
    btn.classList.remove('open');
    btn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  });
  overlay.appendChild(closeBtn);

  // Clone nav links into overlay
  var navLinks = document.querySelector('.nav-links');
  if (navLinks) {
    navLinks.querySelectorAll('a').forEach(function (link) {
      var a = document.createElement('a');
      a.href = link.href;
      a.textContent = link.textContent;
      if (link.classList.contains('nav-cta')) a.classList.add('nav-cta');
      if (link.classList.contains('active')) a.classList.add('active');
      a.addEventListener('click', function () {
        overlay.classList.remove('open');
        btn.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      });
      overlay.appendChild(a);
    });
  }

  document.body.appendChild(overlay);

  // Toggle open/close
  btn.addEventListener('click', function () {
    var isOpen = overlay.classList.contains('open');
    if (isOpen) {
      overlay.classList.remove('open');
      btn.classList.remove('open');
      btn.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    } else {
      overlay.classList.add('open');
      btn.classList.add('open');
      btn.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
    }
  });
})();
