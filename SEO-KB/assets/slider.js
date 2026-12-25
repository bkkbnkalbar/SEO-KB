(function () {
  document.querySelectorAll('.slider').forEach(function (slider) {
    var jalur = slider.querySelector('.slider-jalur');
    var slide = jalur.children;
    if (slide.length < 2) return;
    var diam = window.matchMedia('(prefers-reduced-motion: reduce)');
    var aktif = 0, jeda = diam.matches, tahan = false;
    var kendali = document.createElement('div');
    kendali.className = 'slider-kendali';

    function tombol(teks, label, klik) {
      var b = document.createElement('button');
      b.type = 'button';
      b.textContent = teks;
      b.setAttribute('aria-label', label);
      b.addEventListener('click', klik);
      kendali.appendChild(b);
      return b;
    }
    function tandai(i) {
      aktif = i;
      titik.forEach(function (t, n) { t.setAttribute('aria-current', n === i); });
      // Tautan di banner yang tersembunyi tidak ikut urutan Tab.
      Array.prototype.forEach.call(slide, function (s, n) { s.inert = n !== i; });
    }
    function ke(i) {
      i = (i + slide.length) % slide.length;
      jalur.scrollTo({ left: i * jalur.clientWidth, behavior: diam.matches ? 'auto' : 'smooth' });
    }

    tombol('‹', 'Banner sebelumnya', function () { ke(aktif - 1); });
    var titik = Array.prototype.map.call(slide, function (s, n) {
      var t = tombol('', 'Banner ' + (n + 1), function () { ke(n); });
      t.className = 'titik';
      return t;
    });
    tombol('›', 'Banner berikutnya', function () { ke(aktif + 1); });
    var putar = tombol('', '', function () { jeda = !jeda; labelPutar(); });
    function labelPutar() {
      putar.textContent = jeda ? '▶' : '❚❚';
      putar.setAttribute('aria-label', jeda ? 'Putar otomatis' : 'Jeda putar otomatis');
    }
    labelPutar();
    slider.appendChild(kendali);
    tandai(0);

    jalur.addEventListener('scroll', function () {
      var i = Math.round(jalur.scrollLeft / jalur.clientWidth);
      if (i !== aktif) tandai(i);
    }, { passive: true });
    ['mouseenter', 'focusin'].forEach(function (e) { slider.addEventListener(e, function () { tahan = true; }); });
    ['mouseleave', 'focusout'].forEach(function (e) { slider.addEventListener(e, function () { tahan = false; }); });
    setInterval(function () { if (!jeda && !tahan && !document.hidden) ke(aktif + 1); }, 6000);
  });
})();
