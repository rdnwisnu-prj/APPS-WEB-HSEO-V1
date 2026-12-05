/* HSEO front-end: nav, reveal, countUp, filters, modal, multi-step form. Vanilla JS. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  // sticky nav shadow + mobile menu
  var nav = $('.hx-nav');
  function onScroll() { if (nav) nav.classList.toggle('scrolled', window.scrollY > 8); }
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
  var burger = $('.hx-burger'), menu = $('.hx-menu');
  if (burger && menu) {
    var setMenu = function (o) {
      menu.classList.toggle('open', o);
      burger.setAttribute('aria-expanded', o);
      burger.setAttribute('aria-label', o ? 'Tutup menu' : 'Menu');
      var ic = burger.querySelector('i'); if (ic) ic.className = o ? 'fas fa-times' : 'fas fa-bars';
      document.documentElement.style.overflow = o ? 'hidden' : '';
    };
    burger.addEventListener('click', function () { setMenu(!menu.classList.contains('open')); });
    menu.addEventListener('click', function (e) { if (e.target.closest('a') && !e.target.closest('a[href="#"]')) setMenu(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && menu.classList.contains('open')) { setMenu(false); burger.focus(); } });
    window.addEventListener('resize', function () { if (window.innerWidth > 860 && menu.classList.contains('open')) setMenu(false); });
  }

  // scroll reveal
  var rv = $$('.rv');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, { threshold: .12 });
    rv.forEach(function (el, i) { el.style.transitionDelay = (i % 4) * 70 + 'ms'; io.observe(el); });
  } else { rv.forEach(function (el) { el.classList.add('in'); }); }

  // count up
  function countUp(el) {
    var to = parseInt(el.getAttribute('data-count'), 10) || 0, suf = el.getAttribute('data-suffix') || '', t0 = null, d = 1400;
    function f(t) {
      if (!t0) t0 = t; var p = Math.min((t - t0) / d, 1), v = Math.floor(to * (1 - Math.pow(1 - p, 3)));
      el.textContent = v.toLocaleString('id-ID') + suf; if (p < 1) requestAnimationFrame(f);
    }
    requestAnimationFrame(f);
  }
  var cs = $$('[data-count]');
  if ('IntersectionObserver' in window) {
    var io2 = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { countUp(e.target); io2.unobserve(e.target); } }); }, { threshold: .5 });
    cs.forEach(function (c) { io2.observe(c); });
  } else { cs.forEach(countUp); }

  // toast
  window.hxToast = function (msg) {
    var t = document.createElement('div'); t.className = 'hx-toast'; t.textContent = msg; document.body.appendChild(t);
    requestAnimationFrame(function () { t.classList.add('show'); });
    setTimeout(function () { t.classList.remove('show'); setTimeout(function () { t.remove(); }, 400); }, 3200);
  };
  var flash = $('[data-flash]'); if (flash) window.hxToast(flash.getAttribute('data-flash'));

  // modal
  $$('[data-modal]').forEach(function (b) {
    b.addEventListener('click', function (e) { e.preventDefault(); var m = document.getElementById(b.getAttribute('data-modal')); if (m) m.classList.add('open'); });
  });
  $$('.hx-modal').forEach(function (m) {
    m.addEventListener('click', function (e) { if (e.target === m || e.target.classList.contains('x')) m.classList.remove('open'); });
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') $$('.hx-modal.open').forEach(function (m) { m.classList.remove('open'); }); });

  // jadwal filter (kategori + sertifikasi + cari) & view toggle
  var jf = $('#jadwal-filter');
  if (jf) {
    var items = $$('[data-kat]'), state = { kat: 'all', sert: 'all', q: '' }, empty = $('#jadwal-empty');
    function apply() {
      var n = 0;
      items.forEach(function (el) {
        var ok = (state.kat === 'all' || el.getAttribute('data-kat') === state.kat) &&
          (state.sert === 'all' || el.getAttribute('data-sert') === state.sert) &&
          (!state.q || el.getAttribute('data-title').indexOf(state.q) > -1);
        el.style.display = ok ? '' : 'none'; if (ok) n++;
      });
      if (empty) empty.style.display = n ? 'none' : 'block';
    }
    $$('[data-fkat]', jf).forEach(function (c) {
      c.addEventListener('click', function () { $$('[data-fkat]', jf).forEach(function (x) { x.classList.remove('on'); }); c.classList.add('on'); state.kat = c.getAttribute('data-fkat'); apply(); });
    });
    $$('[data-fsert]', jf).forEach(function (c) {
      c.addEventListener('click', function () { $$('[data-fsert]', jf).forEach(function (x) { x.classList.remove('on'); }); c.classList.add('on'); state.sert = c.getAttribute('data-fsert'); apply(); });
    });
    var q = $('#jadwal-q'); if (q) q.addEventListener('input', function () { state.q = q.value.trim().toLowerCase(); apply(); });
    $$('[data-view]').forEach(function (b) {
      b.addEventListener('click', function () {
        $$('[data-view]').forEach(function (x) { x.classList.remove('on'); }); b.classList.add('on');
        var v = b.getAttribute('data-view');
        $('#view-card').style.display = v === 'card' ? '' : 'none'; $('#view-table').style.display = v === 'table' ? '' : 'none';
        try { localStorage.setItem('hx-view', v); } catch (e) { }
      });
    });
    try { var sv = localStorage.getItem('hx-view'); if (sv) { var sb = $('[data-view="' + sv + '"]'); if (sb) sb.click(); } } catch (e) { }
  }

  // multi-step registration
  var form = $('#daftar-form');
  if (form) {
    var panes = $$('.hx-pane', form), steps = $$('.hx-step'), cur = 0;
    var selT = $('#id_training'), selJ = $('#id_jadwal');
    function show(i) {
      cur = i;
      panes.forEach(function (p, k) { p.classList.toggle('on', k === i); });
      steps.forEach(function (s, k) { s.classList.toggle('on', k === i); s.classList.toggle('done', k < i); });
      if (i === 2) fillSummary();
      window.scrollTo({ top: form.getBoundingClientRect().top + window.scrollY - 110, behavior: 'smooth' });
    }
    function setBad(el, bad, text) {
      var f = el.closest('.hx-field'); if (!f) return; f.classList.toggle('bad', bad);
      el.classList.toggle('err', bad); var m = $('.msg', f); if (m && text) m.textContent = text;
    }
    function valid(i) {
      var ok = true;
      $$('[data-req]', panes[i]).forEach(function (el) {
        var v = (el.value || '').trim(), bad = !v, txt = 'Wajib diisi';
        if (!bad && el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { bad = true; txt = 'Format email tidak valid'; }
        if (!bad && el.getAttribute('data-tel') && !/^[0-9+\-\s()]{8,20}$/.test(v)) { bad = true; txt = 'Nomor telepon tidak valid'; }
        setBad(el, bad, txt); if (bad) ok = false;
      });
      return ok;
    }
    // jadwal options depend on training
    function filterJadwal() {
      var t = selT.value, firstOk = null;
      $$('option', selJ).forEach(function (o) {
        if (!o.value) return; var show = o.getAttribute('data-t') === t; o.hidden = !show; o.disabled = !show; if (show && !firstOk) firstOk = o;
      });
      if (selJ.selectedOptions[0] && selJ.selectedOptions[0].disabled) selJ.value = '';
      var hint = $('#jadwal-hint'); if (hint) hint.style.display = (t && !firstOk) ? 'block' : 'none';
    }
    if (selT) { selT.addEventListener('change', filterJadwal); filterJadwal(); }
    function fillSummary() {
      var set = function (k, v) { var e = document.getElementById('sum-' + k); if (e) e.textContent = v || '-'; };
      set('training', selT.selectedOptions[0] ? selT.selectedOptions[0].text : '');
      set('jadwal', selJ.selectedOptions[0] && selJ.value ? selJ.selectedOptions[0].text : 'Belum dipilih (tim kami akan menghubungi)');
      ['nama', 'email', 'telp', 'perusahaan', 'jabatan', 'kota', 'jumlah_peserta', 'nik'].forEach(function (n) { set(n, form.elements[n] ? form.elements[n].value : ''); });
      var r = form.querySelector('input[name=metode_bayar]:checked'); set('bayar', r ? r.parentNode.querySelector('b').textContent : '');
    }
    $$('[data-next]', form).forEach(function (b) { b.addEventListener('click', function () { if (valid(cur)) show(cur + 1); }); });
    $$('[data-prev]', form).forEach(function (b) { b.addEventListener('click', function () { show(cur - 1); }); });
    $$('.hx-opt input', form).forEach(function (r) {
      r.addEventListener('change', function () { $$('.hx-opt', form).forEach(function (o) { o.classList.toggle('on', o.querySelector('input').checked); }); });
    });
    $$('[data-req]', form).forEach(function (el) { el.addEventListener('input', function () { setBad(el, false); }); });
    form.addEventListener('submit', function (e) {
      if (!valid(0) || !valid(1)) { e.preventDefault(); show(!valid(0) ? 0 : 1); return; }
      var b = $('[type=submit]', form); if (b) { b.disabled = true; b.textContent = 'Mengirim…'; }
    });
    var start = parseInt(form.getAttribute('data-start'), 10) || 0; if (start) show(start);
    $$('.hx-opt input:checked', form).forEach(function (r) { r.parentNode.classList.add('on'); });
  }
})();

/* v3: carousel beranda */
(function () {
  var root = document.getElementById('hx-slider'); if (!root) return;
  var track = root.querySelector('.hx-slides'), n = track.children.length, i = 0, timer;
  var dots = [].slice.call(root.querySelectorAll('.hx-dots button'));
  function go(k) { i = (k + n) % n; track.style.transform = 'translateX(' + (-100 * i) + '%)'; dots.forEach(function (d, x) { d.classList.toggle('on', x === i); }); }
  function auto() { clearInterval(timer); if (n > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(function () { go(i + 1); }, 6000); }
  var p = root.querySelector('.prev'), nx = root.querySelector('.next');
  if (p) p.addEventListener('click', function () { go(i - 1); auto(); });
  if (nx) nx.addEventListener('click', function () { go(i + 1); auto(); });
  dots.forEach(function (d, x) { d.addEventListener('click', function () { go(x); auto(); }); });
  var sx = null;
  root.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
  root.addEventListener('touchend', function (e) { if (sx === null) return; var dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50) { go(i + (dx < 0 ? 1 : -1)); auto(); } sx = null; });
  root.addEventListener('mouseenter', function () { clearInterval(timer); }); root.addEventListener('mouseleave', auto);
  auto();
})();

/* v4: scroll effects (parallax hero, reading progress) */
(function () {
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
  var par = [].slice.call(document.querySelectorAll('[data-parallax]'));
  var fg = [].slice.call(document.querySelectorAll('[data-parallax-fg]'));
  var prog = document.querySelector('.hx-progress'), post = document.querySelector('.hx-prose');
  var ticking = false;

  function reset() { if (reduce.matches) par.concat(fg).forEach(function (el) { el.style.transform = ''; el.style.opacity = ''; }); update(); }
  function update() {
    ticking = false;
    var y = window.scrollY;
    if (!reduce.matches && y < window.innerHeight * 1.2) {
      par.forEach(function (el) { el.style.transform = 'translate3d(0,' + (y * parseFloat(el.getAttribute('data-parallax'))).toFixed(1) + 'px,0)'; });
      fg.forEach(function (el) { el.style.transform = 'translate3d(0,' + (y * 0.12).toFixed(1) + 'px,0)'; el.style.opacity = Math.max(0, 1 - y / (window.innerHeight * 0.9)).toFixed(3); });
    }
    if (prog && post) { var r = post.getBoundingClientRect(), t = r.height - window.innerHeight * 0.6; prog.style.transform = 'scaleX(' + (t > 0 ? Math.min(1, Math.max(0, -r.top / t)) : 1) + ')'; }
  }
  if (par.length || fg.length || prog) {
    window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    if (reduce.addEventListener) reduce.addEventListener('change', reset); else if (reduce.addListener) reduce.addListener(reset);
    update();
  }

  // salin tautan (halaman artikel)
  var cp = document.querySelector('[data-copy]');
  if (cp) cp.addEventListener('click', function () {
    var u = cp.getAttribute('data-copy');
    var done = function () { if (window.hxToast) window.hxToast('Tautan disalin'); };
    if (navigator.clipboard) navigator.clipboard.writeText(u).then(done, function () { window.prompt('Salin tautan:', u); });
    else window.prompt('Salin tautan:', u);
  });
})();
