window.__IMG_DATA={};


  if (!HTMLButtonElement.prototype.hasOwnProperty('commandForElement')) {
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[commandfor]');
      if (!btn) return;
      const target = document.getElementById(btn.getAttribute('commandfor'));
      if (!target) return;
      const command = btn.getAttribute('command') || '';
      if (command.startsWith('--')) {
        target.dispatchEvent(
          Object.assign(new Event('command', { bubbles: false, cancelable: true }), {
            command,
            source: btn,
          })
        );
        return;
      }
      switch (command) {
        case 'show-modal': target.showModal?.(); break;
        case 'close': target.close?.(); break;
        case 'show-popover':
          target.showPopover?.();
          btn.setAttribute('aria-expanded', 'true');
          break;
        case 'hide-popover':
          target.hidePopover?.();
          btn.setAttribute('aria-expanded', 'false');
          break;
      }
      // Sync aria-expanded when popover is toggled by other means (e.g. light-dismiss)
      if (command === 'show-popover' && typeof target.addEventListener === 'function') {
        target.addEventListener('toggle', (evt) => {
          btn.setAttribute('aria-expanded', evt.newState === 'open' ? 'true' : 'false');
        }, { once: true });
      }
    });
  }



/* Generador de códigos QR sin internet (modo byte, corrección M, versiones 1-10). */
(function () {
  var ECC = [-1, 10, 16, 26, 18, 24, 16, 18, 22, 22, 26];
  var BLOCKS = [-1, 1, 1, 1, 2, 2, 4, 4, 4, 5, 5];
  function rawModules(ver) {
    var r = (16 * ver + 128) * ver + 64;
    if (ver >= 2) { var n = Math.floor(ver / 7) + 2; r -= (25 * n - 10) * n - 55; if (ver >= 7) r -= 36; }
    return r;
  }
  function dataCodewords(ver) { return Math.floor(rawModules(ver) / 8) - ECC[ver] * BLOCKS[ver]; }
  function mul(x, y) { var z = 0; for (var i = 7; i >= 0; i--) { z = (z << 1) ^ ((z >>> 7) * 0x11D); z ^= ((y >>> i) & 1) * x; } return z & 0xFF; }
  function divisor(degree) {
    var r = []; for (var i = 0; i < degree - 1; i++) r.push(0); r.push(1);
    var root = 1;
    for (var i2 = 0; i2 < degree; i2++) {
      for (var j = 0; j < r.length; j++) { r[j] = mul(r[j], root); if (j + 1 < r.length) r[j] ^= r[j + 1]; }
      root = mul(root, 0x02);
    }
    return r;
  }
  function remainder(data, div) {
    var r = div.map(function () { return 0; });
    data.forEach(function (b) {
      var f = b ^ r.shift(); r.push(0);
      div.forEach(function (c, i) { r[i] ^= mul(c, f); });
    });
    return r;
  }
  function alignPositions(ver, size) {
    if (ver === 1) return [];
    var n = Math.floor(ver / 7) + 2;
    var step = Math.ceil((ver * 4 + 4) / (n * 2 - 2)) * 2;
    var res = [6];
    for (var pos = size - 7; res.length < n; pos -= step) res.splice(1, 0, pos);
    return res;
  }
  function encode(text) {
    var bytes = Array.from(new TextEncoder().encode(text));
    var ver = 1;
    for (; ver <= 10; ver++) { var cc = ver < 10 ? 8 : 16; if (4 + cc + bytes.length * 8 <= dataCodewords(ver) * 8) break; }
    if (ver > 10) ver = 10;
    var bits = [];
    function put(v, n) { for (var i = n - 1; i >= 0; i--) bits.push((v >>> i) & 1); }
    put(4, 4); put(bytes.length, ver < 10 ? 8 : 16); bytes.forEach(function (b) { put(b, 8); });
    var cap = dataCodewords(ver) * 8;
    put(0, Math.min(4, cap - bits.length));
    put(0, (8 - bits.length % 8) % 8);
    for (var pad = 0xEC; bits.length < cap; pad ^= 0xEC ^ 0x11) put(pad, 8);
    var data = [];
    for (var i = 0; i < bits.length; i += 8) { var v = 0; for (var k = 0; k < 8; k++) v = (v << 1) | bits[i + k]; data.push(v); }
    // ecc + interleave
    var nb = BLOCKS[ver], el = ECC[ver], raw = Math.floor(rawModules(ver) / 8);
    var nShort = nb - raw % nb, shortLen = Math.floor(raw / nb);
    var div = divisor(el), blocks = [], p = 0;
    for (var b = 0; b < nb; b++) {
      var dat = data.slice(p, p + shortLen - el + (b < nShort ? 0 : 1)); p += dat.length;
      var ecc = remainder(dat, div);
      if (b < nShort) dat.push(0);
      blocks.push(dat.concat(ecc));
    }
    var all = [];
    for (var c = 0; c < blocks[0].length; c++) for (var j = 0; j < blocks.length; j++) if (c !== shortLen - el || j >= nShort) all.push(blocks[j][c]);
    // matrix
    var size = ver * 4 + 17;
    var mod = [], fn = [];
    for (var y = 0; y < size; y++) { mod.push(new Array(size).fill(false)); fn.push(new Array(size).fill(false)); }
    function setF(x, y, d) { mod[y][x] = d; fn[y][x] = true; }
    for (var t = 0; t < size; t++) { setF(6, t, t % 2 === 0); setF(t, 6, t % 2 === 0); }
    function finder(cx, cy) { for (var dy = -4; dy <= 4; dy++) for (var dx = -4; dx <= 4; dx++) { var d = Math.max(Math.abs(dx), Math.abs(dy)), xx = cx + dx, yy = cy + dy; if (xx >= 0 && xx < size && yy >= 0 && yy < size) setF(xx, yy, d !== 2 && d !== 4); } }
    finder(3, 3); finder(size - 4, 3); finder(3, size - 4);
    var al = alignPositions(ver, size), na = al.length;
    for (var ai = 0; ai < na; ai++) for (var aj = 0; aj < na; aj++) {
      if ((ai === 0 && aj === 0) || (ai === 0 && aj === na - 1) || (ai === na - 1 && aj === 0)) continue;
      for (var dy2 = -2; dy2 <= 2; dy2++) for (var dx2 = -2; dx2 <= 2; dx2++) setF(al[ai] + dx2, al[aj] + dy2, Math.max(Math.abs(dx2), Math.abs(dy2)) !== 1);
    }
    function format(mask) {
      var d = (0 << 3) | mask, rem = d; // M = 0
      for (var i = 0; i < 10; i++) rem = (rem << 1) ^ ((rem >>> 9) * 0x537);
      var bitsF = ((d << 10) | rem) ^ 0x5412;
      function g(i) { return ((bitsF >>> i) & 1) !== 0; }
      for (var i1 = 0; i1 <= 5; i1++) setF(8, i1, g(i1));
      setF(8, 7, g(6)); setF(8, 8, g(7)); setF(7, 8, g(8));
      for (var i2 = 9; i2 < 15; i2++) setF(14 - i2, 8, g(i2));
      for (var i3 = 0; i3 < 8; i3++) setF(size - 1 - i3, 8, g(i3));
      for (var i4 = 8; i4 < 15; i4++) setF(8, size - 15 + i4, g(i4));
      setF(8, size - 8, true);
    }
    format(0);
    if (ver >= 7) {
      var rem2 = ver; for (var r2 = 0; r2 < 12; r2++) rem2 = (rem2 << 1) ^ ((rem2 >>> 11) * 0x1F25);
      var vb = (ver << 12) | rem2;
      for (var vi = 0; vi < 18; vi++) { var bit = ((vb >>> vi) & 1) !== 0, a = size - 11 + vi % 3, bb = Math.floor(vi / 3); setF(a, bb, bit); setF(bb, a, bit); }
    }
    // codewords
    var idx = 0;
    for (var right = size - 1; right >= 1; right -= 2) {
      if (right === 6) right = 5;
      for (var vert = 0; vert < size; vert++) for (var jj = 0; jj < 2; jj++) {
        var x = right - jj, up = ((right + 1) & 2) === 0, yy2 = up ? size - 1 - vert : vert;
        if (!fn[yy2][x] && idx < all.length * 8) { mod[yy2][x] = ((all[idx >>> 3] >>> (7 - (idx & 7))) & 1) !== 0; idx++; }
      }
    }
    function maskBit(m, x, y) {
      switch (m) {
        case 0: return (x + y) % 2 === 0; case 1: return y % 2 === 0; case 2: return x % 3 === 0; case 3: return (x + y) % 3 === 0;
        case 4: return (Math.floor(x / 3) + Math.floor(y / 2)) % 2 === 0; case 5: return x * y % 2 + x * y % 3 === 0;
        case 6: return (x * y % 2 + x * y % 3) % 2 === 0; default: return ((x + y) % 2 + x * y % 3) % 2 === 0;
      }
    }
    function applyMask(m) { for (var y = 0; y < size; y++) for (var x = 0; x < size; x++) if (!fn[y][x] && maskBit(m, x, y)) mod[y][x] = !mod[y][x]; }
    function penalty() {
      var p = 0, dark = 0;
      for (var y = 0; y < size; y++) { var run = 1; for (var x = 1; x < size; x++) { if (mod[y][x] === mod[y][x - 1]) { run++; if (run === 5) p += 3; else if (run > 5) p++; } else run = 1; } }
      for (var x2 = 0; x2 < size; x2++) { var run2 = 1; for (var y2 = 1; y2 < size; y2++) { if (mod[y2][x2] === mod[y2 - 1][x2]) { run2++; if (run2 === 5) p += 3; else if (run2 > 5) p++; } else run2 = 1; } }
      for (var y3 = 0; y3 < size - 1; y3++) for (var x3 = 0; x3 < size - 1; x3++) { var c = mod[y3][x3]; if (c === mod[y3][x3 + 1] && c === mod[y3 + 1][x3] && c === mod[y3 + 1][x3 + 1]) p += 3; }
      for (var y4 = 0; y4 < size; y4++) for (var x4 = 0; x4 < size; x4++) if (mod[y4][x4]) dark++;
      p += Math.floor(Math.abs(dark * 20 - size * size * 10) / (size * size)) * 10;
      return p;
    }
    var best = 0, bestP = Infinity;
    for (var m = 0; m < 8; m++) { applyMask(m); format(m); var pp = penalty(); if (pp < bestP) { bestP = pp; best = m; } applyMask(m); }
    applyMask(best); format(best);
    return { size: size, mod: mod };
  }
  window.__offlineQr = function (text, dark, light) {
    var hex = function (c, d) { c = String(c || d).replace('#', ''); return '#' + c; };
    var q = encode(text), margin = 4, n = q.size + margin * 2, path = '';
    for (var y = 0; y < q.size; y++) for (var x = 0; x < q.size; x++) if (q.mod[y][x]) path += 'M' + (x + margin) + ' ' + (y + margin) + 'h1v1h-1z';
    var svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + n + ' ' + n + '" shape-rendering="crispEdges"><rect width="100%" height="100%" fill="' + hex(light, 'ffffff') + '"/><path d="' + path + '" fill="' + hex(dark, '000000') + '"/></svg>';
    return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
  };
})();




/* Arranque de la versión sin internet: fotos, módulos y conexión local. */
(function () {
  var imgUrls = {
    'mar-camarones-ajillo.jpg': 'imagenes/platos/mariscos/mar-camarones-ajillo.jpg',
    'mar-ceviche.jpg': 'imagenes/platos/ceviches/mar-ceviche.jpg',
    'mar-cordero.jpg': 'imagenes/platos/carnes/mar-cordero.jpg',
    'mar-crudo-callo.jpg': 'imagenes/platos/ceviches/mar-crudo-callo.jpg',
    'mar-ensalada-griega.jpg': 'imagenes/platos/entradas/mar-ensalada-griega.jpg',
    'mar-limonada.jpg': 'imagenes/platos/bebidas/mar-limonada.jpg',
    'mar-mezze.jpg': 'imagenes/platos/entradas/mar-mezze.jpg',
    'mar-paella-marinera.jpg': 'imagenes/platos/mariscos/mar-paella-marinera.jpg',
    'mar-pesca-del-dia.jpg': 'imagenes/platos/mariscos/mar-pesca-del-dia.jpg',
    'mar-pulpo-parrilla.jpg': 'imagenes/platos/mariscos/mar-pulpo-parrilla.jpg',
    'mar-rib-eye.jpg': 'imagenes/platos/carnes/mar-rib-eye.jpg',
    'mar-spritz.jpg': 'imagenes/platos/bebidas/mar-spritz.jpg',
    'mar-terraza-la-paz.jpg': 'imagenes/restaurante/mar-terraza-la-paz.jpg',
    'mar-vino-blanco.jpg': 'imagenes/platos/vinos/mar-vino-blanco.jpg',
    'mar-vino-tinto.jpg': 'imagenes/platos/vinos/mar-vino-tinto.jpg',
  };
  // Fotos guardadas en pruebas anteriores (carrito, etc.) se vuelven a enlazar.
  var MAP_KEY = 'md-offline:img-map';
  var oldMap = {};
  try { oldMap = JSON.parse(localStorage.getItem(MAP_KEY) || '{}'); } catch (e) { oldMap = {}; }
  var newMap = {};
  Object.keys(oldMap).slice(-200).forEach(function (k) { newMap[k] = oldMap[k]; });
  Object.keys(imgUrls).forEach(function (name) { newMap[name] = name; });
  try { localStorage.setItem(MAP_KEY, JSON.stringify(newMap)); } catch (e) { /* nada */ }
  function swapUrl(value) {
    if (!value) return value;
    var out = value.replace(/__IMG__([\w.-]+\.jpg)/g, function (_, name) { return imgUrls[name] || ''; });
    out = out.replace(/blob:[^\s,"')]+/g, function (url) { var name = newMap[url]; return name && imgUrls[name] ? imgUrls[name] : url; });
    return out;
  }
  window.__offlineImg = swapUrl;
  function fix(root) {
    root.querySelectorAll('*').forEach(function (el) {
      for (var i = 0; i < el.attributes.length; i++) {
        var attr = el.attributes[i];
        if (attr.value.indexOf('__IMG__') !== -1) {
          var resolved = swapUrl(attr.value);
          if (attr.name === 'data-src') el.setAttribute('src', resolved);
          el.setAttribute(attr.name, resolved);
        }
      }
      if (el.tagName === 'TEMPLATE') fix(el.content);
      if (el.tagName === 'SCRIPT' && el.type === 'application/json' && el.textContent.indexOf('__IMG__') !== -1) el.textContent = swapUrl(el.textContent);
    });
  }
  fix(document);
  document.addEventListener('error', function (event) {
    var el = event.target;
    if (!el || el.tagName !== 'IMG') return;
    var src = el.getAttribute('src') || '';
    var next = swapUrl(src);
    if (next && next !== src) el.setAttribute('src', next);
  }, true);

  // 2) Módulos de la plataforma
  var urls = {};
  document.querySelectorAll('script[type="offline/source"]').forEach(function (script) {
    urls[script.dataset.name] = URL.createObjectURL(new Blob([script.textContent], { type: 'text/javascript' }));
  });
  window.__offlineAsset = function (src) {
    var name = String(src).replace(/^.*__ASSET__/, '').replace(/^.*\//, '').split('?')[0];
    return urls[name] || src;
  };
  var imports = {};
  Object.keys(urls).forEach(function (name) { imports['@theme/' + name.replace(/\.js$/, '')] = urls[name]; });
  var map = document.createElement('script');
  map.type = 'importmap';
  map.textContent = JSON.stringify({ imports: imports });
  document.head.appendChild(map);
  document.querySelectorAll('script[type="offline/module"]').forEach(function (script) {
    var url = urls[script.dataset.asset];
    if (url) import(url).catch(function (error) { console.error('Mesa Dorada:', script.dataset.asset, error); });
  });
})();
