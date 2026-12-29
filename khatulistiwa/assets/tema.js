(function () {
  var d = document, akar = d.documentElement;
  var menu = d.getElementById('menu'), tMenu = d.querySelector('.tombol-menu');

  if (menu && tMenu) {
    tMenu.addEventListener('click', function () {
      tMenu.setAttribute('aria-expanded', menu.classList.toggle('buka'));
    });
    menu.querySelectorAll('.menu-item-has-children').forEach(function (li) {
      var b = d.createElement('button');
      b.type = 'button';
      b.className = 'anak';
      b.setAttribute('aria-expanded', 'false');
      b.setAttribute('aria-label', 'Submenu ' + li.querySelector('a').textContent.trim());
      b.addEventListener('click', function () {
        b.setAttribute('aria-expanded', li.classList.toggle('terbuka'));
      });
      li.insertBefore(b, li.querySelector('.sub-menu'));
    });
    d.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      var li = d.activeElement && d.activeElement.closest('.terbuka');
      if (li) {
        var b = li.querySelector('.anak');
        li.classList.remove('terbuka');
        b.setAttribute('aria-expanded', 'false');
        b.focus();
      } else if (menu.classList.contains('buka')) {
        menu.classList.remove('buka');
        tMenu.setAttribute('aria-expanded', 'false');
        tMenu.focus();
      }
    });
  }

  d.querySelectorAll('[data-buka]').forEach(function (b) {
    var dlg = d.getElementById(b.dataset.buka);
    b.addEventListener('click', function () {
      dlg.showModal();
      dlg.querySelector('input').focus();
    });
    dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
  });

  var tMode = d.querySelector('[data-mode-ganti]');
  if (tMode) {
    tMode.addEventListener('click', function () {
      var gelap = getComputedStyle(akar).colorScheme === 'dark';
      akar.dataset.mode = gelap ? 'terang' : 'gelap';
      try { localStorage.setItem('kht-mode', akar.dataset.mode); } catch (e) {}
    });
  }

  d.querySelectorAll('[data-salin]').forEach(function (b) {
    b.addEventListener('click', function () {
      var awal = b.textContent;
      function lapor(t) { b.textContent = t; setTimeout(function () { b.textContent = awal; }, 2000); }
      if (!navigator.clipboard) { window.prompt('Salin tautan ini:', b.dataset.salin); return; }
      navigator.clipboard.writeText(b.dataset.salin).then(function () { lapor('Tersalin'); }, function () { lapor('Gagal menyalin'); });
    });
  });

  // Hitung satu kali per artikel per kunjungan.
  if (window.khtBaca) {
    try {
      if (!sessionStorage.getItem(window.khtBaca)) {
        sessionStorage.setItem(window.khtBaca, '1');
        fetch(window.khtBaca, { method: 'POST', keepalive: true }).catch(function () {});
      }
    } catch (e) {}
  }
})();
