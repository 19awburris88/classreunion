(function () {
  var nav    = document.getElementById('site-nav');
  var toggle = document.getElementById('nav-toggle');
  var menu   = document.getElementById('mobile-menu');

  if (!nav || !toggle || !menu) return;

  // Scroll behavior
  window.addEventListener('scroll', function () {
    if (window.scrollY > 40) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
  }, { passive: true });

  // Mobile menu toggle
  toggle.addEventListener('click', function () {
    var isOpen = toggle.classList.contains('open');
    if (isOpen) {
      toggle.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
      menu.hidden = true;
      nav.classList.remove('menu-open');
      document.body.style.overflow = '';
    } else {
      toggle.classList.add('open');
      toggle.setAttribute('aria-expanded', 'true');
      menu.hidden = false;
      nav.classList.add('menu-open');
      document.body.style.overflow = 'hidden';
    }
  });

  // Close mobile menu on link click
  var mobileLinks = menu.querySelectorAll('a');
  mobileLinks.forEach(function (link) {
    link.addEventListener('click', function () {
      toggle.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
      menu.hidden = true;
      nav.classList.remove('menu-open');
      document.body.style.overflow = '';
    });
  });

  // Highlight current page link
  var currentPath = window.location.pathname;
  var allNavLinks = document.querySelectorAll('#site-nav a');
  allNavLinks.forEach(function (link) {
    var href = link.getAttribute('href') || '';
    var linkPath = href.replace(window.location.origin, '');
    if (linkPath && linkPath !== '/' && currentPath.indexOf(linkPath) === 0) {
      link.closest('li') && link.closest('li').classList.add('current-menu-item');
    }
  });
})();
