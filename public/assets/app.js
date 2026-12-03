(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var ICONS = {
    success: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>',
    error: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4"/><path d="M12 17h.01"/><circle cx="12" cy="12" r="10"/></svg>',
    info: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>'
  };
  var T = window.I18N || {};
  function t(k, d) { return T[k] || d; }
  function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; }

  /* ---------- Toasts ---------- */
  function toast(type, title, message) {
    var stack = $('.toasts');
    if (!stack) { stack = document.createElement('div'); stack.className = 'toasts'; stack.setAttribute('aria-live', 'polite'); document.body.appendChild(stack); }
    var el = document.createElement('div');
    el.className = 'toast ' + (type || 'info');
    el.setAttribute('role', type === 'error' ? 'alert' : 'status');
    el.innerHTML = '<div class="ti">' + (ICONS[type] || ICONS.info) + '</div><div><b>' + esc(title) + '</b>' + (message ? '<p>' + esc(message) + '</p>' : '') + '</div>' +
      '<button class="x" type="button" aria-label="' + esc(t('dismiss', 'Dismiss')) + '"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button><div class="bar"></div>';
    stack.appendChild(el);
    var close = function () { if (el.classList.contains('out')) return; el.classList.add('out'); setTimeout(function () { el.remove(); }, 300); };
    el.querySelector('.x').addEventListener('click', close);
    var timer = setTimeout(close, 4800);
    el.addEventListener('mouseenter', function () { clearTimeout(timer); el.querySelector('.bar').style.animationPlayState = 'paused'; });
    el.addEventListener('mouseleave', function () { timer = setTimeout(close, 1600); });
  }
  window.GM = { toast: toast };
  var flash = $('#flash-data');
  if (flash) { try { JSON.parse(flash.textContent).forEach(function (f) { toast(f.type, f.title, f.message); }); } catch (e) {} }

  /* ---------- Topbar shadow on scroll ---------- */
  var topbar = $('.topbar');
  if (topbar) {
    var onScroll = function () { topbar.classList.toggle('scrolled', window.scrollY > 4); };
    window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
  }

  /* ---------- Theme: System / Light / Dark (applied before first paint by the inline <head> script) ---------- */
  var THEME_KEY = 'axcore-theme', SB_KEY = 'axcore-sidebar', html = document.documentElement;
  function lsGet(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
  function lsSet(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  var mqDark = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
  function themePref() { var t = lsGet(THEME_KEY); return t === 'light' || t === 'dark' ? t : 'system'; }
  function applyTheme(pref) {
    var dark = pref === 'dark' || (pref === 'system' && mqDark && mqDark.matches);
    html.setAttribute('data-theme', dark ? 'dark' : 'light'); html.setAttribute('data-theme-pref', pref); html.style.colorScheme = dark ? 'dark' : 'light';
    var meta = $('meta[name="theme-color"]'); if (meta) { if (!meta.dataset.light) meta.dataset.light = meta.getAttribute('content'); meta.setAttribute('content', dark ? '#0a0f1a' : meta.dataset.light); }
    $$('[data-theme-set]').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.themeSet === pref ? 'true' : 'false'); });
    $$('[data-theme-toggle]').forEach(function (b) { var l = dark ? b.dataset.labelLight : b.dataset.labelDark; if (l) { b.setAttribute('aria-label', l); b.setAttribute('title', l); } b.setAttribute('aria-pressed', dark ? 'true' : 'false'); });
  }
  function setTheme(pref) { lsSet(THEME_KEY, pref); applyTheme(pref); }
  $$('[data-theme-set]').forEach(function (b) { b.addEventListener('click', function (e) { e.stopPropagation(); setTheme(b.dataset.themeSet); }); });
  $$('[data-theme-toggle]').forEach(function (b) { b.addEventListener('click', function () { setTheme(html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark'); }); });
  if (mqDark && mqDark.addEventListener) mqDark.addEventListener('change', function () { if (themePref() === 'system') applyTheme('system'); });
  window.addEventListener('storage', function (e) { if (e.key === THEME_KEY) applyTheme(themePref()); });
  applyTheme(themePref());

  /* ---------- Sidebar: desktop expanded / collapsible, tablet icon rail + overlay drawer, phone drawer ---------- */
  var mqDesk = window.matchMedia('(min-width:1180px)'), mqTab = window.matchMedia('(min-width:768px)');
  var sbBtns = $$('.menu-btn[data-drawer-toggle]');
  function drawerOpen() { return document.body.classList.contains('drawer-open'); }
  function syncToggle() {
    var rail = html.classList.contains('sb-rail'), open = drawerOpen(), expanded;
    if (mqDesk.matches) expanded = !rail; else expanded = open;
    sbBtns.forEach(function (b) {
      b.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      var label = mqTab.matches ? (expanded ? t('collapseMenu', 'Collapse menu') : t('expandMenu', 'Expand menu')) : (open ? t('closeMenu', 'Close menu') : t('openMenu', 'Open menu'));
      b.setAttribute('aria-label', label); b.setAttribute('title', label);
    });
    $$('[data-drawer-toggle]').forEach(function (b) { if (!b.classList.contains('menu-btn')) b.setAttribute('aria-expanded', open ? 'true' : 'false'); });
  }
  function setDrawer(open) { document.body.classList.toggle('drawer-open', open); syncToggle(); }
  function syncRail() {
    var rail = mqDesk.matches ? lsGet(SB_KEY) === 'collapsed' : mqTab.matches;
    html.classList.toggle('sb-rail', rail);
    setDrawer(false);
  }
  function toggleSidebar() {
    if (mqDesk.matches) { lsSet(SB_KEY, html.classList.contains('sb-rail') ? 'expanded' : 'collapsed'); syncRail(); }
    else setDrawer(!drawerOpen());
  }
  $$('[data-drawer-toggle]').forEach(function (b) { b.addEventListener('click', toggleSidebar); });
  var backdrop = $('.drawer-backdrop'); if (backdrop) backdrop.addEventListener('click', function () { setDrawer(false); });
  $$('.sidebar .nav-link').forEach(function (a) { a.addEventListener('click', function () { if (!mqDesk.matches) setDrawer(false); }); });
  [mqDesk, mqTab].forEach(function (m) { if (m.addEventListener) m.addEventListener('change', syncRail); });
  syncRail();

  /* labels for the icon rail: shown on hover and keyboard focus, never the only way to learn a destination (taps navigate) */
  var railTip = null;
  function showRailTip(a) {
    if (!html.classList.contains('sb-rail') || drawerOpen()) return;
    var label = (a.querySelector('span:not(.nav-count)') || a).textContent.trim(); if (!label) return;
    if (!railTip) { railTip = document.createElement('div'); railTip.className = 'rail-tip'; railTip.setAttribute('role', 'presentation'); document.body.appendChild(railTip); }
    railTip.textContent = label; var r = a.getBoundingClientRect();
    railTip.style.left = (r.right + 10) + 'px'; railTip.style.top = (r.top + r.height / 2 - railTip.offsetHeight / 2) + 'px'; railTip.classList.add('show');
  }
  function hideRailTip() { if (railTip) railTip.classList.remove('show'); }
  $$('.sidebar .nav-link, .sidebar .gym-card').forEach(function (a) {
    a.addEventListener('mouseenter', function () { showRailTip(a); }); a.addEventListener('focus', function () { showRailTip(a); });
    a.addEventListener('mouseleave', hideRailTip); a.addEventListener('blur', hideRailTip);
  });

  /* ---------- Dropdowns (popovers; on phones they open as a bottom sheet) ---------- */
  var mqPhone = window.matchMedia('(max-width:767px)');
  var sheet = null;
  function closeSheet(instant) {
    if (!sheet) return;
    var s = sheet; sheet = null;
    if (s.home.parentNode) { s.home.parentNode.insertBefore(s.menu, s.home); s.home.remove(); }
    s.dd.classList.remove('open');
    if (s.toggle) s.toggle.setAttribute('aria-expanded', 'false');
    html.classList.remove('sheet-open');
    if (instant || reduced) s.wrap.remove(); else { s.wrap.classList.add('out'); setTimeout(function () { s.wrap.remove(); }, 200); }
  }
  function openSheet(dd, toggle) {
    closeSheet(true);
    var m = dd.querySelector('.menu'); if (!m) return;
    var home = document.createComment('menu');
    m.parentNode.insertBefore(home, m);
    var wrap = document.createElement('div'); wrap.className = 'sheet-backdrop';
    var panel = document.createElement('div'); panel.className = 'sheet'; panel.setAttribute('role', 'dialog'); panel.setAttribute('aria-modal', 'true');
    var title = dd.getAttribute('data-sheet-title');
    if (title) { var h = document.createElement('div'); h.className = 'sheet-title'; h.textContent = title; panel.appendChild(h); panel.setAttribute('aria-label', title); }
    panel.appendChild(m); wrap.appendChild(panel); document.body.appendChild(wrap);
    wrap.addEventListener('click', function (e) { if (e.target === wrap) closeSheet(); });
    dd.classList.add('open'); toggle.setAttribute('aria-expanded', 'true');
    html.classList.add('sheet-open');
    sheet = { wrap: wrap, menu: m, home: home, dd: dd, toggle: toggle };
    var first = m.querySelector('[aria-checked="true"], a, button'); if (first) { try { first.focus({ preventScroll: true }); } catch (e) {} }
  }
  if (mqPhone.addEventListener) mqPhone.addEventListener('change', function () { closeSheet(true); });
  function closeMenus(except) {
    if (sheet && (!except || sheet.dd !== except)) closeSheet();
    $$('.dropdown.open').forEach(function (d) { if (d !== except && (!sheet || sheet.dd !== d)) { d.classList.remove('open'); var t = d.querySelector('[data-dropdown-toggle]'); if (t) t.setAttribute('aria-expanded', 'false'); } });
  }
  $$('[data-dropdown-toggle]').forEach(function (btn) {
    btn.setAttribute('aria-haspopup', 'true'); btn.setAttribute('aria-expanded', 'false');
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var dd = btn.closest('.dropdown');
      if (mqPhone.matches) { if (sheet && sheet.dd === dd) closeSheet(); else { closeMenus(); openSheet(dd, btn); } return; }
      var open = !dd.classList.contains('open');
      closeMenus(dd); dd.classList.toggle('open', open); btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) placeMenu(dd);
    });
  });
  function placeMenu(dd) {
    var m = dd.querySelector('.menu'); if (!m) return;
    m.style.marginLeft = ''; m.style.marginRight = ''; m.classList.remove('flip-up');
    var r = m.getBoundingClientRect(), vw = document.documentElement.clientWidth, vh = window.innerHeight;
    if (r.right > vw - 8) m.style.marginLeft = -(r.right - vw + 8) + 'px';
    else if (r.left < 8) m.style.marginRight = -(8 - r.left) + 'px';
    r = m.getBoundingClientRect();
    if (r.bottom > vh - 8 && dd.getBoundingClientRect().top > r.height + 16) m.classList.add('flip-up');
  }
  window.addEventListener('resize', function () { var o = $('.dropdown.open'); if (o) placeMenu(o); });
  document.addEventListener('click', function (e) { if (!e.target.closest('.dropdown')) closeMenus(); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { var wasOpen = drawerOpen(); closeMenus(); setDrawer(false); if (wasOpen && sbBtns[0]) sbBtns[0].focus(); var m = $('.modal-backdrop'); if (m) m.remove(); }
    if (e.key === '/' && !/input|textarea|select/i.test((document.activeElement || {}).tagName || '')) { var s = $('.topbar-search input'); if (s && s.offsetParent) { e.preventDefault(); s.focus(); } }
  });

  /* ---------- Confirm modal ---------- */
  function confirmModal(opts) {
    return new Promise(function (resolve) {
      var wrap = document.createElement('div');
      wrap.className = 'modal-backdrop';
      wrap.innerHTML = '<div class="modal" role="dialog" aria-modal="true" aria-labelledby="mt"><div class="mi">' + ICONS.error + '</div><h3 id="mt">' + esc(opts.title) + '</h3><p>' + esc(opts.message) + '</p>' +
        '<div class="actions"><button type="button" class="btn btn-secondary" data-no>' + esc(t('cancel', 'Cancel')) + '</button><button type="button" class="btn ' + (opts.tone === 'primary' ? 'btn-primary' : 'btn-danger') + '" data-yes>' + esc(opts.confirm) + '</button></div></div>';
      document.body.appendChild(wrap);
      var done = function (v) { wrap.remove(); resolve(v); };
      wrap.addEventListener('click', function (e) { if (e.target === wrap) done(false); });
      wrap.querySelector('[data-no]').addEventListener('click', function () { done(false); });
      var yes = wrap.querySelector('[data-yes]'); yes.addEventListener('click', function () { done(true); }); yes.focus();
    });
  }
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (form.dataset.confirm && form.dataset.confirmed !== '1') {
      e.preventDefault();
      confirmModal({ title: form.dataset.confirmTitle || t('areYouSure', 'Are you sure?'), message: form.dataset.confirm, confirm: form.dataset.confirmLabel || t('confirm', 'Confirm'), tone: form.dataset.confirmTone })
        .then(function (ok) { if (ok) { form.dataset.confirmed = '1'; if (form.requestSubmit) form.requestSubmit(); else form.submit(); } });
      return;
    }
    if (form.dataset.submitting === '1') { e.preventDefault(); return; }
    if ((form.getAttribute('method') || '').toLowerCase() === 'post') {
      form.dataset.submitting = '1';
      var btn = e.submitter || form.querySelector('[type=submit]');
      if (btn && btn.classList.contains('btn')) btn.classList.add('is-loading');
      setTimeout(function () { form.dataset.submitting = ''; if (btn) btn.classList.remove('is-loading'); }, 9000);
    }
  }, true);

  /* ---------- Count up ---------- */
  function countUp(el) {
    var end = parseFloat(el.dataset.count || '0'); var dec = parseInt(el.dataset.decimals || '0', 10);
    var pre = el.dataset.prefix || ''; var suf = el.dataset.suffix || '';
    var loc = T.locale || 'en-US'; var server = el.textContent;
    var fmt = function (v) { var neg = v < 0; v = Math.abs(v); var n; try { n = v.toLocaleString(loc, { minimumFractionDigits: dec, maximumFractionDigits: dec }); } catch (e) { n = v.toFixed(dec); } return (neg ? '-' : '') + pre + n + suf; };
    if (reduced || end === 0) { return; }
    var start = performance.now(), dur = 1100;
    (function tick(now) { var p = Math.min(1, (now - start) / dur); var e = 1 - Math.pow(1 - p, 3); el.textContent = p < 1 ? fmt(end * e) : server; if (p < 1) requestAnimationFrame(tick); })(start);
  }
  var counters = $$('[data-count]');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) { entries.forEach(function (en) { if (en.isIntersecting) { countUp(en.target); io.unobserve(en.target); } }); }, { threshold: .3 });
    counters.forEach(function (c) { io.observe(c); });
  } else counters.forEach(countUp);

  /* ---------- Chart helpers ---------- */
  $$('.chart .line').forEach(function (p) { try { p.style.setProperty('--len', Math.ceil(p.getTotalLength())); } catch (e) {} });
  var tip = null;
  function showTip(el, x, y) {
    if (!tip) { tip = document.createElement('div'); tip.className = 'tip'; document.body.appendChild(tip); }
    tip.innerHTML = '<b>' + esc(el.dataset.tip) + '</b>' + (el.dataset.tipSub ? '<small>' + esc(el.dataset.tipSub) + '</small>' : '');
    var r = tip.getBoundingClientRect();
    tip.style.left = Math.min(window.innerWidth - r.width - 8, Math.max(8, x - r.width / 2)) + 'px';
    tip.style.top = Math.max(8, y - r.height - 14) + 'px';
    tip.classList.add('show');
  }
  $$('[data-tip]').forEach(function (el) {
    el.addEventListener('mousemove', function (e) { showTip(el, e.clientX, e.clientY); });
    el.addEventListener('mouseleave', function () { if (tip) tip.classList.remove('show'); });
    el.addEventListener('click', function (e) { e.stopPropagation(); showTip(el, e.clientX, e.clientY); });
  });
  document.addEventListener('click', function () { if (tip) tip.classList.remove('show'); });
  window.addEventListener('scroll', function () { if (tip) tip.classList.remove('show'); }, { passive: true });

  /* ---------- Misc ---------- */
  $$('[data-toggle-password]').forEach(function (b) {
    b.addEventListener('click', function () { var i = $(b.dataset.togglePassword); if (!i) return; var show = i.type === 'password'; i.type = show ? 'text' : 'password'; b.setAttribute('aria-pressed', show ? 'true' : 'false'); b.classList.toggle('on', show); });
  });
  $$('[data-print]').forEach(function (b) { b.addEventListener('click', function () { window.print(); }); });
  $$('[data-autosubmit]').forEach(function (el) { el.addEventListener('change', function () { if (el.form) { var c = el.closest('.date-chip'); if (c) c.classList.add('is-busy'); el.form.submit(); } }); });

  /* scrolling tab bars (accounting periods): keep the active tab in view */
  $$('.period-bar').forEach(function (bar) { var a = bar.querySelector('.active'); if (a && bar.scrollWidth > bar.clientWidth) bar.scrollLeft += a.getBoundingClientRect().left - bar.getBoundingClientRect().left - (bar.clientWidth - a.offsetWidth) / 2; });

  /* date chip: the whole chip opens the native date picker (the input sits invisibly on top of it) */
  $$('[data-date-chip]').forEach(function (i) {
    i.addEventListener('click', function () { if (typeof i.showPicker === 'function') { try { i.showPicker(); } catch (e) {} } });
  });

  /* copy a link (public booking page, calendar feed) with a toast as feedback */
  function copyText(text) {
    var legacy = function () { var ta = document.createElement('textarea'); ta.value = text; ta.setAttribute('readonly', ''); ta.style.position = 'fixed'; ta.style.top = '0'; ta.style.opacity = '0'; document.body.appendChild(ta); ta.select(); var ok = false; try { ok = document.execCommand('copy'); } catch (e) {} ta.remove(); return ok; };
    if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(text).then(function () { return true; }, function () { return legacy(); });
    return Promise.resolve(legacy());
  }
  $$('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function (e) {
      e.preventDefault();
      var text = b.getAttribute('data-copy');
      copyText(text).then(function (ok) { toast(ok ? 'success' : 'error', ok ? t('copied', 'Link copied') : t('copyFailed', 'Could not copy the link'), text); });
    });
  });

  /* dashboard set-up card can be hidden (remembered per clinic in this browser) */
  $$('[data-dismiss-setup]').forEach(function (b) {
    b.addEventListener('click', function () {
      var s = b.closest('[data-setup-key]'); if (!s) return;
      lsSet(s.getAttribute('data-setup-key'), '1');
      s.classList.add('is-leaving'); setTimeout(function () { s.hidden = true; }, reduced ? 0 : 240);
    });
  });

  /* after a failed submit, bring the first field with an error into view (focus it on devices with a keyboard) */
  var firstErr = $('.has-error input:not([type=hidden]), .has-error select, .has-error textarea');
  if (firstErr) {
    setTimeout(function () {
      try { firstErr.scrollIntoView({ block: 'center', behavior: reduced ? 'auto' : 'smooth' }); } catch (e) { firstErr.scrollIntoView(); }
      if (!window.matchMedia('(pointer:coarse)').matches) { try { firstErr.focus({ preventScroll: true }); } catch (e) {} }
    }, 350);
  }

  /* ---------- Logo dropzone ---------- */
  $$('[data-dropzone]').forEach(function (zone) {
    var input = zone.querySelector('input[type=file]'); var img = zone.querySelector('.preview img'); var name = zone.querySelector('[data-file-name]');
    var show = function (file) {
      if (!file || !/^image\//.test(file.type)) return;
      var rd = new FileReader(); rd.onload = function () { if (img) { img.src = rd.result; img.hidden = false; } var ph = zone.querySelector('.preview .ph'); if (ph) ph.hidden = true; }; rd.readAsDataURL(file);
      if (name) name.textContent = file.name;
    };
    input.addEventListener('change', function () { show(input.files[0]); });
    ['dragenter', 'dragover'].forEach(function (ev) { zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('drag'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('drag'); }); });
    zone.addEventListener('drop', function (e) { if (e.dataTransfer.files.length) { input.files = e.dataTransfer.files; show(input.files[0]); } });
  });

  /* ---------- Brand colour swatches ---------- */
  $$('[data-color-sync]').forEach(function (wrap) {
    var picker = wrap.querySelector('input[type=color]'); var radios = $$('input[type=radio]', wrap); var hidden = wrap.querySelector('input[type=hidden]');
    radios.forEach(function (r) { r.addEventListener('change', function () { hidden.value = r.value; picker.value = r.value; }); });
    picker.addEventListener('input', function () { hidden.value = picker.value; radios.forEach(function (r) { r.checked = r.value.toLowerCase() === picker.value.toLowerCase(); }); });
  });

  /* ---------- Signature pad ---------- */
  $$('[data-signature-pad]').forEach(function (pad) {
    var canvas = pad.querySelector('canvas'); var input = $(pad.dataset.signaturePad); var ctx = canvas.getContext('2d');
    var drawing = false, drawn = false, last = null;
    function size() {
      var ratio = Math.max(window.devicePixelRatio || 1, 1); var rect = canvas.getBoundingClientRect();
      var data = drawn ? canvas.toDataURL() : null;
      canvas.width = rect.width * ratio; canvas.height = rect.height * ratio; ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
      ctx.lineWidth = 2.4; ctx.lineCap = 'round'; ctx.lineJoin = 'round'; ctx.strokeStyle = '#0f1222';
      if (data) { var im = new Image(); im.onload = function () { ctx.drawImage(im, 0, 0, rect.width, rect.height); }; im.src = data; }
    }
    function pos(e) { var r = canvas.getBoundingClientRect(); return { x: e.clientX - r.left, y: e.clientY - r.top }; }
    canvas.addEventListener('pointerdown', function (e) { drawing = true; last = pos(e); canvas.setPointerCapture(e.pointerId); e.preventDefault(); });
    canvas.addEventListener('pointermove', function (e) {
      if (!drawing) return; var p = pos(e);
      ctx.beginPath(); ctx.moveTo(last.x, last.y); ctx.quadraticCurveTo(last.x, last.y, (last.x + p.x) / 2, (last.y + p.y) / 2); ctx.lineTo(p.x, p.y); ctx.stroke();
      last = p; if (!drawn) { drawn = true; pad.classList.add('signed'); var h = pad.querySelector('.hint'); if (h) h.textContent = t('signed', 'Signed. Thank you.'); }
    });
    ['pointerup', 'pointercancel', 'pointerleave'].forEach(function (ev) { canvas.addEventListener(ev, function () { drawing = false; }); });
    var clear = pad.querySelector('[data-clear]');
    if (clear) clear.addEventListener('click', function () { ctx.clearRect(0, 0, canvas.width, canvas.height); drawn = false; pad.classList.remove('signed'); var h = pad.querySelector('.hint'); if (h) h.textContent = h.dataset.text; input.value = ''; });
    var form = pad.closest('form'); if (form) form.addEventListener('submit', function () { input.value = drawn ? canvas.toDataURL('image/png') : ''; });
    window.addEventListener('resize', size); size();
  });
})();
