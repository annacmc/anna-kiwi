/* Geocities Mode: dial-up screen and sparkle trail. Plain JavaScript, no dependencies.
   Both are off under prefers-reduced-motion. Colours and timing come from CSS custom
   properties on [data-geo]: --sparkle (comma list) and --dial-ms. */
(function () {
  var root = document.querySelector('[data-geo]');
  if (!root) return;
  var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (calm) return;
  var css = getComputedStyle(root);
  var colours = (css.getPropertyValue('--sparkle') || '#FFFF66').split(',').map(function (c) { return c.trim(); });
  var dialMs = parseInt(css.getPropertyValue('--dial-ms') || '3600', 10);

  /* Dial-up: once per browser session. */
  var dial = root.querySelector('[data-dial]');
  var KEY = 'anna-geo-dialup';
  var seen = false;
  try { seen = sessionStorage.getItem(KEY) === '1'; } catch (e) {}
  if (dial && !seen) {
    try { sessionStorage.setItem(KEY, '1'); } catch (e) {}
    var status = dial.querySelector('[data-dial-status]');
    var bar = dial.querySelector('[data-dial-bar]');
    var btn = dial.querySelector('[data-dial-btn]');
    var steps = ['Dialing…', 'Verifying username and password…', 'Logging on to network…', 'Connected at 56,000 bps'];
    var timers = [], ending = false, prev = document.activeElement;
    var onKey = function (e) { if (e.key === 'Escape') end(); };
    var end = function () {
      if (ending) return; ending = true;
      timers.forEach(clearTimeout);
      document.removeEventListener('keydown', onKey);
      dial.classList.add('done');
      setTimeout(function () { dial.hidden = true; }, 400);
      if (prev && prev.focus) prev.focus();
    };
    dial.hidden = false;
    if (btn) btn.focus();
    document.addEventListener('keydown', onKey);
    dial.querySelectorAll('[data-skip]').forEach(function (b) { b.addEventListener('click', end); });
    steps.forEach(function (s, i) {
      timers.push(setTimeout(function () {
        status.textContent = s;
        bar.style.width = Math.round((i + 1) / steps.length * 100) + '%';
      }, i * dialMs / steps.length));
    });
    timers.push(setTimeout(end, dialMs + 400));
  }

  /* Sparkle trail: mouse only, at most 24 sparkles, stops when the mouse is still. */
  var cv = root.querySelector('[data-sparks]');
  if (!cv) return;
  var parts = [], raf = 0, last = 0;
  root.addEventListener('pointermove', function (e) {
    if (e.pointerType !== 'mouse') return;
    var now = performance.now();
    if (now - last < 70) return;
    last = now;
    if (parts.length > 24) parts.shift();
    parts.push({ x: e.clientX, y: e.clientY, vx: (Math.random() - 0.5) * 60, vy: -20 - Math.random() * 40,
      r: 2 + Math.random() * 2.5, c: colours[Math.floor(Math.random() * colours.length)], t: 0, life: 0.6 + Math.random() * 0.4 });
    if (!raf) loop();
  }, { passive: true });
  function loop() {
    var prevT = performance.now(), dpr = window.devicePixelRatio || 1, g = cv.getContext('2d');
    var frame = function (now) {
      var dt = Math.min(0.05, (now - prevT) / 1000); prevT = now;
      var w = window.innerWidth, h = window.innerHeight;
      if (cv.width !== Math.round(w * dpr) || cv.height !== Math.round(h * dpr)) { cv.width = Math.round(w * dpr); cv.height = Math.round(h * dpr); }
      g.setTransform(dpr, 0, 0, dpr, 0, 0);
      g.clearRect(0, 0, w, h);
      parts = parts.filter(function (p) { p.t += dt; return p.t < p.life; });
      parts.forEach(function (p) {
        p.vy += 140 * dt; p.x += p.vx * dt; p.y += p.vy * dt;
        var k = 1 - p.t / p.life, r = p.r * (0.4 + 0.6 * k);
        g.globalAlpha = k; g.fillStyle = p.c;
        g.beginPath();
        g.moveTo(p.x, p.y - r * 2); g.quadraticCurveTo(p.x, p.y, p.x + r * 2, p.y);
        g.quadraticCurveTo(p.x, p.y, p.x, p.y + r * 2); g.quadraticCurveTo(p.x, p.y, p.x - r * 2, p.y);
        g.quadraticCurveTo(p.x, p.y, p.x, p.y - r * 2); g.fill();
      });
      g.globalAlpha = 1;
      raf = parts.length ? requestAnimationFrame(frame) : 0;
    };
    raf = requestAnimationFrame(frame);
  }
})();
