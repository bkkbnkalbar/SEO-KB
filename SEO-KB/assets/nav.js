(function () {
  var nav = document.getElementById('menu-utama');
  var tombol = document.querySelector('.menu-toggle');
  if (!nav || !tombol) return;
  tombol.addEventListener('click', function () {
    tombol.setAttribute('aria-expanded', nav.classList.toggle('buka'));
  });
  nav.querySelectorAll('.menu-item-has-children').forEach(function (li) {
    var b = document.createElement('button');
    b.type = 'button';
    b.className = 'sub-toggle';
    b.textContent = '▾';
    b.setAttribute('aria-expanded', 'false');
    b.setAttribute('aria-label', 'Buka submenu ' + li.querySelector('a').textContent.trim());
    b.addEventListener('click', function () {
      b.setAttribute('aria-expanded', li.classList.toggle('terbuka'));
    });
    li.insertBefore(b, li.querySelector('.sub-menu'));
  });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    nav.querySelectorAll('.terbuka').forEach(function (li) {
      li.classList.remove('terbuka');
      li.querySelector(':scope > .sub-toggle').setAttribute('aria-expanded', 'false');
    });
    if (document.activeElement) document.activeElement.blur();
  });
})();
