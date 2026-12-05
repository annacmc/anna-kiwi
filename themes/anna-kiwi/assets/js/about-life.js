/* About me life story: one pen line drawn by scrolling. No dependencies.
   Each scene is an SVG with a hidden .ak-guide path. The main line is stitched from the guides at runtime.
   A scene can pause the pen part-way through (data-holds="0.4 0.7", fractions of its guide), and always
   pauses at its end. Moving parts (data-mv) play during the pause given by data-hold (default: the last). */
(function () {
  var root = document.querySelector('.ak-life');
  if (!root) return;
  var main = root.querySelector('.ak-main');
  var pen = root.querySelector('.ak-pen');
  var chapters = [].slice.call(root.querySelectorAll('.ak-ch'));
  var scenes = chapters.map(function (c) { return c.querySelector('.ak-art'); });
  var inks = scenes.map(function (s) { return [].slice.call(s.querySelectorAll('.ak-ink path')); });
  var movers = scenes.map(function (s) { return [].slice.call(s.querySelectorAll('[data-mv]')); });
  var countEl = root.querySelector('[data-ak-count]');
  var countWord = root.querySelector('[data-ak-count-word]');
  var countScene = countEl ? chapters.indexOf(countEl.closest('.ak-ch')) : -1;
  var calm = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };
  var idxCache = [];
  var total = 0, lens = [], V = [], pts = [], holds = [], ticking = false, building = false;
  inks.forEach(function (list) { list.forEach(function (p) { p.setAttribute('pathLength', '1'); p.style.strokeDasharray = '1'; }); });
  function rnd(i) { var x = Math.sin(i * 127.1 + 311.7) * 43758.5453; return x - Math.floor(x); }
  function clamp(v) { return v < 0 ? 0 : v > 1 ? 1 : v; }
  function unit(dx, dy) { var l = Math.hypot(dx, dy) || 1; return { x: dx / l, y: dy / l }; }
  function sampleGuide(svg) {
    var g = svg.querySelector('.ak-guide');
    var L = g.getTotalLength();
    var n = Math.max(40, Math.ceil(L / 4));
    var m = svg.getScreenCTM(), r = root.getBoundingClientRect(), sp = svg.createSVGPoint();
    var out = [];
    for (var i = 0; i <= n; i++) {
      var p = g.getPointAtLength(L * i / n);
      sp.x = p.x; sp.y = p.y;
      var q = sp.matrixTransform(m);
      out.push({ x: q.x - r.left, y: q.y - r.top, f: i / n });
    }
    return out;
  }
  var MOVES = ['wave', 'plain', 'swing', 'plain', 'wave', 'plain', 'plain', 'wave', 'plain'];
  // Connectors that tie one clean open loop half way along (connector index: which side the loop sits).
  var LOOPS = { 5: { side: 1, radii: [12, 19, 9] } };
  function connector(a, aPrev, b, bNext, k) {
    var ta = unit(a.x - aPrev.x, a.y - aPrev.y), tb = unit(bNext.x - b.x, bNext.y - b.y);
    var dist = Math.hypot(b.x - a.x, b.y - a.y), h = Math.max(60, Math.abs(b.y - a.y) * 0.55);
    var P1 = { x: a.x + ta.x * h, y: a.y + ta.y * h }, P2 = { x: b.x - tb.x * h, y: b.y - tb.y * h };
    var move = MOVES[k % MOVES.length], size = 0.6 + rnd(k) * 0.8, side = rnd(k + 9) > 0.5 ? 1 : -1;
    var n = Math.max(60, Math.ceil(dist / 3)), out = [];
    var loops = move === 'loop' ? [0.5] : move === 'double' ? [0.36, 0.64] : [];
    var lr = (move === 'double' ? 16 : 24) + 14 * size;
    var win = Math.min(0.26, (lr * 3.4) / Math.max(dist, 1));
    for (var i = 1; i < n; i++) {
      var t = i / n, u = 1 - t;
      var x = u*u*u*a.x + 3*u*u*t*P1.x + 3*u*t*t*P2.x + t*t*t*b.x;
      var y = u*u*u*a.y + 3*u*u*t*P1.y + 3*u*t*t*P2.y + t*t*t*b.y;
      var T = unit(3*u*u*(P1.x-a.x) + 6*u*t*(P2.x-P1.x) + 3*t*t*(b.x-P2.x), 3*u*u*(P1.y-a.y) + 6*u*t*(P2.y-P1.y) + 3*t*t*(b.y-P2.y));
      var N = { x: -T.y, y: T.x }, off = 0, along = 0, env = Math.pow(Math.sin(Math.PI * t), 2);
      if (move === 'swing') off = side * (36 + 30 * size) * env;
      if (move === 'wave') off = side * 18 * size * Math.sin(2 * Math.PI * t) * env;
      if (move === 'squiggle' && t > 0.3 && t < 0.7) { var s = (t - 0.3) / 0.4; off = 13 * size * Math.sin(s * Math.PI * 4) * Math.pow(Math.sin(s * Math.PI), 2); }
      for (var li = 0; li < loops.length; li++) {
        var t0 = loops[li] - win / 2;
        if (t > t0 && t < t0 + win) {
          var w = (t - t0) / win, th = 2 * Math.PI * (w - Math.sin(2 * Math.PI * w) / (2 * Math.PI)), sg = li % 2 ? -side : side;
          along += -lr * 1.9 * Math.sin(th); off += sg * lr * 0.85 * (1 - Math.cos(th));
        }
      }
      out.push({ x: x + N.x * off + T.x * along, y: y + N.y * off + T.y * along, s: -1 });
    }
    return out;
  }
  function resample(P, step) {
    var out = [P[0]], carry = 0;
    for (var i = 1; i < P.length; i++) {
      var a = P[i - 1], b = P[i], seg = Math.hypot(b.x - a.x, b.y - a.y), d = step - carry;
      while (d <= seg) { var t = d / seg; out.push({ x: a.x + (b.x - a.x) * t, y: a.y + (b.y - a.y) * t, s: b.s, f: a.f + ((b.f || 0) - (a.f || 0)) * t }); d += step; }
      carry = seg - (d - step);
    }
    out.push(P[P.length - 1]);
    return out;
  }
  // Smooth: a few passes everywhere, many more on the wandering parts between scenes,
  // easing in near each scene so the join stays put.
  function relax(P, passes, extra) {
    var w = P.map(function () { return 0; });
    var dIn = 1e9;
    for (var i = 0; i < P.length; i++) { dIn = P[i].s >= 0 ? 0 : dIn + 1; w[i] = dIn; }
    dIn = 1e9;
    for (var j = P.length - 1; j >= 0; j--) { dIn = P[j].s >= 0 ? 0 : dIn + 1; w[j] = Math.min(w[j], dIn); }
    for (var k = 0; k < passes + extra; k++) {
      var Q = [P[0]];
      for (var i2 = 1; i2 < P.length - 1; i2++) {
        var on = k < passes || w[i2] > 6 + (k - passes) * 0.25;
        if (!on) { Q.push(P[i2]); continue; }
        Q.push({ x: (P[i2 - 1].x + 2 * P[i2].x + P[i2 + 1].x) / 4, y: (P[i2 - 1].y + 2 * P[i2].y + P[i2 + 1].y) / 4, s: P[i2].s, f: P[i2].f });
      }
      Q.push(P[P.length - 1]); P = Q;
    }
    return P;
  }
  function smoothPath(P) {
    var d = 'M' + P[0].x.toFixed(1) + ' ' + P[0].y.toFixed(1);
    for (var i = 0; i < P.length - 1; i++) {
      var p0 = P[i - 1] || P[i], p1 = P[i], p2 = P[i + 1], p3 = P[i + 2] || p2;
      d += 'C' + (p1.x + (p2.x - p0.x) / 6).toFixed(1) + ' ' + (p1.y + (p2.y - p0.y) / 6).toFixed(1) + ' ' +
           (p2.x - (p3.x - p1.x) / 6).toFixed(1) + ' ' + (p2.y - (p3.y - p1.y) / 6).toFixed(1) + ' ' + p2.x.toFixed(1) + ' ' + p2.y.toFixed(1);
    }
    return d;
  }
  // A drawn loop, like a handwritten l: the pen runs forward, swings back over itself and carries on,
  // leaving the path pointing the same way it came in, so both joins stay smooth.
  function addLoops(P) {
    Object.keys(LOOPS).forEach(function (key) {
      var k = +key, cfg = LOOPS[key], a = -1, b = -1;
      for (var i = 0; i < P.length; i++) if (P[i].s === k) a = i;
      for (var j = a + 1; j < P.length; j++) if (P[j].s === k + 1) { b = j; break; }
      if (a < 0 || b < 0) return;
      // lay the loops out one after another, centred on the middle of the join
      var GAP = 14, spans = cfg.radii.map(function (r) { return r * 1.3; });
      var need = spans.reduce(function (x, y) { return x + y + GAP; }, -GAP);
      var mid = Math.round((a + b) / 2), i0 = mid, back = 0;
      while (i0 > a + 1 && back < need / 2) { back += Math.hypot(P[i0].x - P[i0 - 1].x, P[i0].y - P[i0 - 1].y); i0--; }
      var cuts = [], cur = i0;
      spans.forEach(function (adv, n) {
        var len = 0, e = cur;
        while (e < b - 1 && len < adv) { len += Math.hypot(P[e + 1].x - P[e].x, P[e + 1].y - P[e].y); e++; }
        cuts.push({ s: cur, e: e, len: len, r: cfg.radii[n] });
        var g = 0; cur = e; while (cur < b - 1 && g < GAP) { g += Math.hypot(P[cur + 1].x - P[cur].x, P[cur + 1].y - P[cur].y); cur++; }
      });
      for (var c = cuts.length - 1; c >= 0; c--) {
        var q0 = cuts[c], A = P[q0.s], B = P[q0.e], T = unit(B.x - A.x, B.y - A.y), N = { x: -T.y * cfg.side, y: T.x * cfg.side };
        var n = Math.max(40, Math.round(q0.r * 4)), loop = [];
        for (var q = 1; q < n; q++) {
          var t = q / n, th = 2 * Math.PI * t, along = q0.len * t + q0.r * Math.sin(th), off = q0.r * (1 - Math.cos(th));
          loop.push({ x: A.x + T.x * along + N.x * off, y: A.y + T.y * along + N.y * off, s: -1 });
        }
        P = P.slice(0, q0.s + 1).concat(loop, P.slice(q0.e));
      }
    });
    return P;
  }
  // Keep the wandering line out from behind the caption text when scene and caption sit side by side.
  function avoidCaptions(P) {
    var r = root.getBoundingClientRect(), M = 14, R = [];
    chapters.forEach(function (ch) {
      var c = ch.querySelector('.ak-cap'), f = ch.querySelector('.ak-scene');
      if (!c || !f) return;
      var a = c.getBoundingClientRect(), b = f.getBoundingClientRect();
      if (a.left >= b.right - 1 || a.right <= b.left + 1) R.push({ l: a.left - r.left - M, r: a.right - r.left + M, t: a.top - r.top - M, b: a.bottom - r.top + M });
    });
    if (!R.length) return P;
    P = P.slice();
    // Find each run of line points behind a caption, pick the cheapest way out (left, right, up or down),
    // and slide the whole run that way, easing the move off over the neighbouring points so the bend stays smooth.
    var W = 60;
    function inside(p, q) { return p.x > q.l && p.x < q.r && p.y > q.t && p.y < q.b; }
    for (var it = 0; it < 12; it++) {
      var moved = false;
      R.forEach(function (q) {
        var i = 0;
        while (i < P.length) {
          if (P[i].s >= 0 || !inside(P[i], q)) { i++; continue; }
          var j = i; while (j + 1 < P.length && P[j + 1].s < 0 && inside(P[j + 1], q)) j++;
          var need = { l: 0, r: 0, t: 0, b: 0 };
          for (var k = i; k <= j; k++) {
            need.l = Math.max(need.l, P[k].x - q.l); need.r = Math.max(need.r, q.r - P[k].x);
            need.t = Math.max(need.t, P[k].y - q.t); need.b = Math.max(need.b, q.b - P[k].y);
          }
          var dir = 'l'; ['r', 't', 'b'].forEach(function (d) { if (need[d] < need[dir]) dir = d; });
          var amt = need[dir] + 2, dx = dir === 'l' ? -amt : dir === 'r' ? amt : 0, dy = dir === 't' ? -amt : dir === 'b' ? amt : 0;
          for (var m = Math.max(0, i - W); m <= Math.min(P.length - 1, j + W); m++) {
            if (P[m].s >= 0) continue;
            var gap = m < i ? i - m : m > j ? m - j : 0, f = gap ? 0.5 + 0.5 * Math.cos(Math.PI * gap / W) : 1;
            var nearScene = 1e9;
            for (var z = 1; z < 12; z++) { if ((P[m - z] && P[m - z].s >= 0) || (P[m + z] && P[m + z].s >= 0)) { nearScene = z; break; } }
            f *= Math.min(1, nearScene / 12);
            P[m] = { x: P[m].x + dx * f, y: P[m].y + dy * f, s: P[m].s, f: P[m].f };
          }
          moved = true; i = j + 1;
        }
      });
      if (!moved) break;
    }
    return P;
  }
  function build() {
    if (building) return;
    building = true;
    var vh = window.innerHeight, BASE = Math.round(Math.max(80, vh * 0.1));
    pts = [];
    var prev = null;
    scenes.forEach(function (svg, i) {
      var s = sampleGuide(svg);
      if (prev) pts = pts.concat(connector(prev[prev.length - 1], prev[prev.length - 2], s[0], s[1], i - 1));
      pts = pts.concat(s.map(function (p) { return { x: p.x, y: p.y, s: i, f: p.f }; }));
      prev = s;
    });
    pts = relax(resample(pts, 3), 3, 40);
    pts = addLoops(pts);
    pts = avoidCaptions(pts);
    main.setAttribute('d', smoothPath(pts));
    total = main.getTotalLength();
    // Scroll position for each point. Inside a scene the pen also uses scroll for sideways travel
    // (so a seismograph trace draws as you scroll), and stops at each hold.
    var cum = 0, idx = [];
    lens = [0];
    for (var i = 1; i < pts.length; i++) { cum += Math.hypot(pts[i].x - pts[i - 1].x, pts[i].y - pts[i - 1].y); lens.push(cum); }
    var k = total / (cum || 1);
    for (var j = 0; j < lens.length; j++) lens[j] *= k;
    pts.forEach(function (p, i) { if (p.s >= 0) { if (!idx[p.s]) idx[p.s] = { a: i, b: i }; idx[p.s].b = i; } });
    idxCache = idx;
    // Even pace: the line draws K px per px of scroll everywhere. The page only moves when the pen needs to
    // go lower than it has been, so loops and sideways runs pin the page instead of rushing.
    vhC = vh; D = Math.round(vh * 0.2);
    chapters.forEach(function (ch, ci) { var want = (ci < chapters.length - 1 ? BASE : 0) + 'px'; if (ch.style.marginBottom !== want) ch.style.marginBottom = want; });
    arr = []; dep = []; RY = []; holds = [];
    var sc = 0, ry = -1e9;
    sA = Math.max(0, pts[0].y - vh * 0.6);
    sc = sA;
    var holdAt = {};
    scenes.forEach(function (svg, si) {
      holds[si] = [];
      var hf = (svg.getAttribute('data-holds') || '').split(/\s+/).filter(Boolean).map(Number);
      hf.forEach(function (f0) { for (var q = idx[si].a; q <= idx[si].b; q++) if (pts[q].f >= f0) { holdAt[q] = (holdAt[q] || []).concat([[si, holds[si].length]]); holds[si].push(0); break; } });
      holdAt[idx[si].b] = (holdAt[idx[si].b] || []).concat([[si, holds[si].length]]); holds[si].push(0);
    });
    for (var i = 0; i < pts.length; i++) {
      if (i > 0) sc += (lens[i] - lens[i - 1]) / K;
      arr[i] = sc;
      if (holdAt[i]) holdAt[i].forEach(function (h) { holds[h[0]][h[1]] = sc; sc += D; });
      dep[i] = sc;
      ry = Math.max(ry, pts[i].y); RY[i] = ry;
    }
    sB = sc;
    trackH = root.offsetHeight;
    var TB = Math.max(sA, RY[RY.length - 1] - vh * 0.6);
    sMax = sB + Math.max(0, trackH - vh - TB);
    root.style.setProperty('--ak-w', (1.8 * scenes[0].getScreenCTM().a).toFixed(2) + 'px');
    main.style.strokeDasharray = total + ' ' + total;
    building = false;
    layout();
    update();
  }
  var K = 1.15, vhC = 0, D = 0, sA = 0, sB = 0, sMax = 0, trackH = 0, arr = [], dep = [], RY = [];
  var pin = document.createElement('div'), stage = document.createElement('div');
  pin.className = 'ak-pin'; stage.className = 'ak-stage';
  root.parentNode.insertBefore(pin, root); pin.appendChild(stage); stage.appendChild(root);
  stage.addEventListener('scroll', function () { stage.scrollTop = 0; });
  function layout() {
    if (calm.matches) { pin.style.height = ''; stage.style.height = ''; stage.style.position = 'static'; root.style.transform = ''; return; }
    stage.style.position = ''; stage.style.height = vhC + 'px';
    pin.style.height = Math.ceil(sMax + vhC) + 'px';
  }
  function search(A, v) { var lo = 0, hi = A.length - 1; if (v <= A[0]) return 0; if (v >= A[hi]) return hi; while (lo < hi - 1) { var m = (lo + hi) >> 1; if (A[m] <= v) lo = m; else hi = m; } return lo; }
  function lenAtS(s) {
    if (!arr.length || s <= arr[0]) return 0;
    var i = search(arr, s);
    if (i >= arr.length - 1 || s <= dep[i]) return lens[i];
    var t = (s - dep[i]) / Math.max(1e-6, arr[i + 1] - dep[i]);
    return lens[i] + (lens[i + 1] - lens[i]) * Math.min(1, t);
  }
  function ryAtLen(L) { var i = search(lens, L); if (i >= lens.length - 1) return RY[RY.length - 1]; var t = (L - lens[i]) / Math.max(1e-6, lens[i + 1] - lens[i]); return RY[i] + (RY[i + 1] - RY[i]) * t; }
  function ease(q) { return q < 0.5 ? 2 * q * q : 1 - Math.pow(-2 * q + 2, 2) / 2; }
  function T(el, t) { el.style.transform = t; }
  function dash(el, q) { el.querySelectorAll('path').forEach(function (p) { p.style.strokeDashoffset = String(1 - q); }); }
  var MOTION = {
    pencil: function (el, q) { T(el, 'translate(' + (-40 * ease(q)).toFixed(1) + 'px,' + (6 * Math.sin(q * 30)).toFixed(1) + 'px) rotate(' + (Math.sin(q * 30) * 4).toFixed(1) + 'deg)'); },
    roll: function (el, q) { var e = ease(q); T(el, 'translate(' + (46 * e).toFixed(1) + 'px,0) rotate(' + (300 * e).toFixed(1) + 'deg)'); },
    swing: function (el, q, k) { T(el, 'rotate(' + (Math.sin(q * 14 + k) * 10 * (1 - q * 0.5)).toFixed(1) + 'deg)'); },
    lid: function (el, q) { T(el, 'translateY(' + (-Math.abs(Math.sin(q * 26)) * 6 * (1 - q * 0.3)).toFixed(1) + 'px) rotate(' + (Math.sin(q * 26) * 4).toFixed(1) + 'deg)'); },
    puff: function (el, q, k) { var p = clamp(q * 1.4 - k * 0.2); T(el, 'translateY(' + (-30 * p).toFixed(1) + 'px) scale(' + (0.6 + 0.6 * p).toFixed(2) + ')'); el.style.opacity = String(p > 0 ? 1 - p : 0); },
    ambulance: function (el, q) { T(el, 'translate(' + (90 * ease(q)).toFixed(1) + 'px,0)'); },
    wheel: function (el, q) { T(el, 'rotate(' + (q * 720).toFixed(1) + 'deg)'); },
    siren: function (el, q) { el.style.opacity = q > 0 && q < 1 && Math.floor(q * 18) % 2 ? '0' : '1'; },
    shake: function (el, q) { var a = q > 0 && q < 0.8 ? (1 - q / 0.8) : 0; T(el, 'translate(' + (Math.sin(q * 90) * 4 * a).toFixed(1) + 'px,0) rotate(' + (Math.sin(q * 70) * 1.5 * a).toFixed(1) + 'deg)'); },
    crack: function (el, q) { dash(el, clamp(q * 1.6)); },
    tilt: function (el, q) { T(el, 'rotate(' + (14 * ease(clamp(q * 1.3))).toFixed(1) + 'deg)'); },
    fall: function (el, q, k) { var p = ease(clamp(q * 1.4 - k * 0.15)); T(el, 'translate(' + (8 * p * (k % 2 ? -1 : 1)).toFixed(1) + 'px,' + (64 * p).toFixed(1) + 'px) rotate(' + (40 * p * (k % 2 ? -1 : 1)).toFixed(1) + 'deg)'); },
    plane: function (el, q) { var e = ease(q); T(el, 'translate(' + (120 * e).toFixed(1) + 'px,' + (-80 * e).toFixed(1) + 'px) rotate(' + (-12 * e).toFixed(1) + 'deg) scale(' + (1 - 0.5 * e).toFixed(3) + ')'); el.style.opacity = String(1 - Math.max(0, (q - 0.75) / 0.25)); },
    pop: function (el, q, k) { var p = clamp(q * 1.6 - k * 0.12); var b = p < 1 ? p * (1 + 0.25 * Math.sin(p * Math.PI)) : 1; T(el, 'scale(' + b.toFixed(3) + ')'); el.style.opacity = p > 0 ? '1' : '0'; },
    glide: function (el, q) { var e = ease(q); T(el, 'translate(' + (-110 * e).toFixed(1) + 'px,' + (14 * e).toFixed(1) + 'px)'); },
    typing: function (el, q) { dash(el, q); },
    steam: function (el, q) { T(el, 'translateY(' + (-14 * q).toFixed(1) + 'px)'); el.style.opacity = String(1 - q * 0.8); },
    chicken: function (el, q) { var e = ease(Math.min(1, q * 1.3)); T(el, 'translate(' + (-40 * e).toFixed(1) + 'px,0) rotate(' + (q > 0.75 ? Math.sin((q - 0.75) * 50) * -12 : 0).toFixed(1) + 'deg)'); },
    leaf: function (el, q, k) { T(el, 'rotate(' + (Math.sin(q * 12 + k) * 6).toFixed(1) + 'deg)'); },
    lava: function (el, q, k) { var e = ease(q), w = Math.sin(q * 9 + k); T(el, 'translateY(' + ((k ? 10 : -16) * e).toFixed(1) + 'px) scale(' + (1 + 0.12 * w).toFixed(3) + ',' + (1 - 0.12 * w).toFixed(3) + ')'); },
    drum: function (el, q) { T(el, 'rotate(' + (q * 180).toFixed(1) + 'deg)'); }
  };
  function tAtS(s, vh) {
    var T;
    if (s < sA) T = Math.max(0, s);
    else if (s < sB) T = Math.max(sA, ryAtLen(lenAtS(s)) - vh * 0.6);
    else { T = Math.max(sA, RY[RY.length - 1] - vh * 0.6); T = Math.min(T + (s - sB), Math.max(T, trackH - vh)); }
    return Math.max(0, Math.min(T, Math.max(0, s)));
  }
  // Keyboard users: when focus lands on a link that is off screen, scroll the page to where it shows.
  root.addEventListener('focusin', function (e) {
    if (calm.matches || !arr.length) return;
    var el = e.target;
    // the browser does its own scroll-into-view right after focus; correct it on the next frame
    requestAnimationFrame(function () { requestAnimationFrame(function () { reveal(el); }); });
  });
  function reveal(el) {
    var vh = vhC || window.innerHeight, rr = root.getBoundingClientRect(), er = el.getBoundingClientRect();
    stage.scrollTop = 0;
    if (er.top > 40 && er.bottom < vh - 40) return;
    var y = er.top - rr.top, want = y - vh * 0.45, lo = 0, hi = sMax;
    for (var n = 0; n < 40; n++) { var m = (lo + hi) / 2; if (tAtS(m, vh) < want) lo = m; else hi = m; }
    window.scrollTo(0, pin.getBoundingClientRect().top + window.pageYOffset + hi);
    update();
  }
  function update() {
    ticking = false;
    var vh = vhC || window.innerHeight;
    if (calm.matches) {
      layout();
      main.style.strokeDashoffset = '0'; pen.style.visibility = 'hidden';
      inks.forEach(function (list) { list.forEach(function (p) { p.style.strokeDashoffset = '0'; }); });
      movers.forEach(function (list) { list.forEach(function (el) { el.style.transform = ''; el.style.opacity = '1'; if (el.hasAttribute('data-draw')) dash(el, 1); }); });
      if (countEl) { countEl.textContent = '42'; countWord.textContent = 'countries'; }
      return;
    }
    var s = -pin.getBoundingClientRect().top, L = s < sA ? 0 : s < sB ? lenAtS(s) : total, T = tAtS(s, vh);
    root.style.transform = T ? 'translateY(' + (-T).toFixed(1) + 'px)' : '';
    main.style.strokeDashoffset = String(total - L);
    if (L > 0) {   /* the pen stays at the end of the line once it is finished */
      var p = main.getPointAtLength(Math.min(L, total));
      pen.setAttribute('transform', 'translate(' + p.x.toFixed(1) + ' ' + p.y.toFixed(1) + ')');
      pen.style.visibility = 'visible';
    } else pen.style.visibility = 'hidden';
    scenes.forEach(function (svg, i) {
      var La = lens[idxCache[i].a], Lb = lens[idxCache[i].b], prevEnd = i ? lens[idxCache[i - 1].b] : 0;
      var st = i ? La - 0.7 * (La - prevEnd) : -0.35 * (Lb - La), en = La + 0.45 * (Lb - La);
      // Scene 1 is the first thing on screen, so it is always fully drawn; the others draw in as the pen reaches them.
      var prog = i ? clamp((L - st) / Math.max(1, en - st)) : 1, list = inks[i], n = list.length;
      list.forEach(function (p, j) { if (!p.closest('[data-draw],[data-mv=typing]')) p.style.strokeDashoffset = String(1 - clamp((prog - (j / n) * 0.55) / 0.45)); });
      var hl = holds[i] || [];
      movers[i].forEach(function (el, k) {
        var hix = el.hasAttribute('data-hold') ? +el.getAttribute('data-hold') : hl.length - 1;
        var h = hl[hix], q = h != null ? clamp((s - h) / D) : 0;
        if (i === scenes.length - 1 && !el.hasAttribute('data-hold')) q = clamp((L - La) / Math.max(1, Lb - La) * 1.2 - 0.2);
        var fn = MOTION[el.getAttribute('data-mv')];
        if (fn) fn(el, q, +(el.getAttribute('data-k') || k));
      });
      if (i === countScene && countEl) {
        var c = Math.max(1, Math.round(1 + 41 * clamp(prog * 1.1)));
        countEl.textContent = String(c); countWord.textContent = c === 1 ? 'country' : 'countries';
      }
    });
  }
  function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
  window.addEventListener('scroll', onScroll, { passive: true });
  var lastW = 0;
  function onResize() { var w = root.clientWidth; if (w !== lastW) { lastW = w; build(); } }
  if ('ResizeObserver' in window) new ResizeObserver(onResize).observe(root); else window.addEventListener('resize', build);
  window.addEventListener('resize', function () { build(); });
  if (calm.addEventListener) calm.addEventListener('change', update);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(build);
  build();
})();
