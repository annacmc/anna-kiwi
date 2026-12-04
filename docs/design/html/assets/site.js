/*
 * anna.kiwi design export: front-end behaviours.
 * Plain JavaScript, no dependencies. Each feature is independent and does nothing
 * if its markup is missing. Everything respects prefers-reduced-motion.
 *
 * Features (each maps to a block or theme module in HANDOFF.md):
 *   1. Colour theme + day/night mode (remembered in localStorage)
 *   2. Dot field background (breathing + cursor bloom)
 *   3. Side tabs (start in header, ease to middle, stop above footer, colour-aware)
 *   4. Collections rail paging
 *   5. Scroll-drawn botanicals
 *   6. Phone/tablet menu overlay
 */
(function () {
  'use strict';
  var page = document.querySelector('.page');
  if (!page) return;
  var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var saveData = navigator.connection && navigator.connection.saveData;
  var store = {
    get: function (k) { try { return window.localStorage.getItem(k); } catch (e) { return null; } },
    set: function (k, v) { try { window.localStorage.setItem(k, v); } catch (e) {} }
  };

  /* 1. Colour theme + day/night mode ------------------------------------ */
  var THEMES = ['pink', 'sage', 'blue'];
  function setTheme(t) {
    if (THEMES.indexOf(t) < 0) return;
    page.setAttribute('data-theme', t);
    document.querySelectorAll('[data-theme-pick]').forEach(function (b) {
      b.setAttribute('aria-pressed', b.getAttribute('data-theme-pick') === t ? 'true' : 'false');
    });
    store.set('anna-theme', t);
    refreshColours();
  }
  function setMode(m) {
    page.setAttribute('data-mode', m);
    document.querySelectorAll('[data-mode-toggle]').forEach(function (b) {
      b.setAttribute('aria-label', m === 'night' ? 'Switch to day mode' : 'Switch to night mode');
    });
    store.set('anna-mode', m);
    refreshColours();
  }
  document.addEventListener('click', function (e) {
    var pick = e.target.closest('[data-theme-pick]');
    if (pick) setTheme(pick.getAttribute('data-theme-pick'));
    if (e.target.closest('[data-mode-toggle]')) setMode(page.getAttribute('data-mode') === 'night' ? 'day' : 'night');
  });
  var savedTheme = store.get('anna-theme');
  var savedMode = store.get('anna-mode') || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'night' : 'day');

  /* 2. Dot field ---------------------------------------------------------- */
  var cv = document.querySelector('[data-dots]');
  var ctx = cv && cv.getContext ? cv.getContext('2d') : null;
  var P = { x: -9999, y: -9999, tx: -9999, ty: -9999, k: 0, inside: false };
  var W = 0, H = 0, D = 1, cols = ['#D4D2D5', '#D4D2D5', '#D4D2D5'], paper = '#FFFFFF';
  function rgb(c) {
    var m = /rgba?\((\d+),\s*(\d+),\s*(\d+)/.exec(c);
    if (m) return [+m[1], +m[2], +m[3]];
    m = /^#?([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i.exec(c.trim());
    return m ? [1, 2, 3].map(function (i) { return parseInt(m[i], 16); }) : [214, 214, 214];
  }
  function mix(a, b, t) { return 'rgb(' + a.map(function (v, i) { return Math.round(v + (b[i] - v) * t); }).join(',') + ')'; }
  function refreshColours() {
    var cs = getComputedStyle(page);
    var ink = rgb(cs.getPropertyValue('--ink')), band = rgb(cs.getPropertyValue('--band'));
    var pap = rgb(cs.getPropertyValue('--paper')), fg = rgb(cs.getPropertyValue('--fg'));
    var night = page.getAttribute('data-mode') === 'night';
    paper = mix(pap, pap, 0);
    var base = night ? mix(pap, fg, 0.16) : mix(pap, ink, 0.2);
    var deep = band.map(function (v, i) { return Math.round(v + (ink[i] - v) * 0.12); });
    cols = night ? [base, mix(pap, band, 0.22), mix(pap, band, 0.36)] : [base, mix(band, deep, 0.4), mix(band, deep, 1)];
    if (calm || !raf) draw(0);
    tint();
  }
  function noise(x, y) {
    function h(i, j) { var n = Math.sin(i * 127.1 + j * 311.7) * 43758.5453; return n - Math.floor(n); }
    var i = Math.floor(x), j = Math.floor(y), fx = x - i, fy = y - j;
    var u = fx * fx * (3 - 2 * fx), v = fy * fy * (3 - 2 * fy);
    var a = h(i, j), b = h(i + 1, j), c = h(i, j + 1), d = h(i + 1, j + 1);
    return a + (b - a) * u + (c - a) * v + (a - b - c + d) * u * v;
  }
  function size() {
    if (!cv) return;
    W = window.innerWidth; H = window.innerHeight; D = Math.min(window.devicePixelRatio || 1, 2);
    cv.width = Math.round(W * D); cv.height = Math.round(H * D);
    cv.style.width = W + 'px'; cv.style.height = H + 'px';
    draw(0);
  }
  function draw(t) {
    if (!ctx || !W) return;
    var G = 22, R2 = 170 * 170, k = P.k, tt = t * 0.12, f = 0.045;
    ctx.setTransform(D, 0, 0, D, 0, 0);
    ctx.fillStyle = paper; ctx.fillRect(0, 0, W, H);
    var paths = [new Path2D(), new Path2D(), new Path2D()];
    for (var gy = 0, py = G / 2; py < H + G; py += G, gy++) {
      for (var gx = 0, px = G / 2; px < W + G; px += G, gx++) {
        var n = calm ? 0.5 : noise(gx * f + tt, gy * f - tt * 0.7);
        var r = 0.6 + n * 0.9, w = 0;
        if (k > 0.01) { var dx = px - P.x, dy = py - P.y; w = Math.exp(-(dx * dx + dy * dy) / R2) * k; r += w * 0.6; }
        var b = w < 0.15 ? 0 : w < 0.5 ? 1 : 2;
        paths[b].moveTo(px + r, py); paths[b].arc(px, py, r, 0, 6.2832);
      }
    }
    for (var i = 0; i < 3; i++) { ctx.fillStyle = cols[i]; ctx.fill(paths[i]); }
  }
  var raf = 0;
  if (cv && ctx) {
    page.addEventListener('pointermove', function (e) {
      P.tx = e.clientX; P.ty = e.clientY;
      if (!P.inside) { P.x = P.tx; P.y = P.ty; }
      P.inside = true;
    }, { passive: true });
    page.addEventListener('pointerleave', function () { P.inside = false; });
    if (!calm && !saveData) {
      var last = performance.now(), acc = 0;
      var frame = function (now) {
        var dt = Math.min(0.05, (now - last) / 1000); last = now; acc += dt;
        P.x += (P.tx - P.x) * Math.min(1, dt * 1.6);
        P.y += (P.ty - P.y) * Math.min(1, dt * 1.6);
        P.k += ((P.inside ? 1 : 0) - P.k) * Math.min(1, dt * 1.2);
        if (acc >= 1 / 30) { acc = 0; draw(now / 1000); }
        raf = requestAnimationFrame(frame);
      };
      var start = function () { if (!raf) { last = performance.now(); raf = requestAnimationFrame(frame); } };
      var stop = function () { if (raf) { cancelAnimationFrame(raf); raf = 0; } };
      document.addEventListener('visibilitychange', function () { document.hidden ? stop() : start(); });
      start();
    }
  }

  /* 3. Side tabs ---------------------------------------------------------- */
  var tabs = document.querySelector('[data-tabs]');
  var hdr = document.querySelector('[data-header]');
  var foot = document.querySelector('[data-foot]');
  function tint() {
    if (!tabs || !document.elementsFromPoint) return;
    tabs.querySelectorAll('.tab').forEach(function (a) {
      var r = a.getBoundingClientRect(), kind = 'on-white';
      var els = document.elementsFromPoint(window.innerWidth - 20, r.top + r.height / 2);
      for (var j = 0; j < els.length; j++) {
        var el = els[j];
        if (tabs.contains(el) || el.tagName === 'CANVAS') continue;
        var c = getComputedStyle(el).backgroundColor, m = /rgba?\(([\d.]+), ([\d.]+), ([\d.]+)(?:, ([\d.]+))?/.exec(c);
        if (!m || (m[4] !== undefined && +m[4] === 0)) continue;
        var L = (0.2126 * m[1] + 0.7152 * m[2] + 0.0722 * m[3]) / 255;
        kind = L < 0.4 ? 'on-dark' : (m[1] > 250 && m[2] > 250 && m[3] > 250) ? 'on-white' : 'on-band';
        break;
      }
      a.classList.remove('on-white', 'on-band', 'on-dark'); a.classList.add(kind);
    });
  }
  function place() {
    if (!tabs || !hdr) return;
    var hh = hdr.offsetHeight, th = tabs.offsetHeight, vh = window.innerHeight;
    var startTop = Math.max(16, hh - th - 24), mid = Math.max(16, (vh - th) / 2);
    var p = Math.min(1, Math.max(0, window.scrollY / Math.max(1, hh)));
    p = p * p * (3 - 2 * p);
    var top = startTop + (mid - startTop) * p;
    if (foot) top = Math.min(top, foot.getBoundingClientRect().top - th - 24);
    tabs.style.transform = 'none';
    tabs.style.top = Math.round(top) + 'px';
    tint();
  }

  /* 4. Collections rail ---------------------------------------------------- */
  var rail = document.querySelector('[data-rail]');
  var prev = document.querySelector('[data-rail-prev]'), next = document.querySelector('[data-rail-next]');
  function railState() {
    if (!rail) return;
    if (prev) prev.disabled = rail.scrollLeft <= 2;
    if (next) next.disabled = rail.scrollLeft + rail.clientWidth >= rail.scrollWidth - 2;
  }
  if (rail) {
    var step = function (dir) { rail.scrollBy({ left: dir * (rail.clientWidth + 16), behavior: calm ? 'auto' : 'smooth' }); };
    if (prev) prev.addEventListener('click', function () { step(-1); });
    if (next) next.addEventListener('click', function () { step(1); });
    rail.addEventListener('scroll', railState, { passive: true });
  }

  /* 5. Scroll-drawn botanicals --------------------------------------------- */
  var draws = document.querySelectorAll('.draw');
  if (draws.length && !calm && 'IntersectionObserver' in window) {
    page.classList.add('armed');
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('seen'); io.unobserve(e.target); } });
    }, { threshold: 0.6 });
    draws.forEach(function (d) { io.observe(d); });
  }

  /* 6. Menu overlay --------------------------------------------------------- */
  var menu = document.getElementById('site-menu');
  var opener = document.querySelector('[data-menu-open]');
  function openMenu() {
    if (!menu) return;
    menu.hidden = false;
    if (opener) opener.setAttribute('aria-expanded', 'true');
    var first = menu.querySelector('a, button'); if (first) first.focus();
  }
  function closeMenu() {
    if (!menu || menu.hidden) return;
    menu.hidden = true;
    if (opener) { opener.setAttribute('aria-expanded', 'false'); opener.focus(); }
  }
  document.addEventListener('click', function (e) {
    if (e.target.closest('[data-menu-open]')) openMenu();
    if (e.target.closest('[data-menu-close]')) closeMenu();
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMenu(); });

  /* Start ------------------------------------------------------------------- */
  if (savedTheme) setTheme(savedTheme);
  setMode(savedMode);
  size(); place(); railState();
  window.addEventListener('resize', function () { size(); place(); railState(); }, { passive: true });
  window.addEventListener('scroll', place, { passive: true });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(place);
})();
