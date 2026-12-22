(function () {
  'use strict';
  var T = window.SizeMatchI18n || {};
  var Core = window.SizeMatchCore;
  function fmt(s) {
    var args = Array.prototype.slice.call(arguments, 1), i = 0;
    return String(s).replace(/%(\d)\$s|%s/g, function (_, n) { return args[n ? n - 1 : i++]; });
  }
  function el(tag, cls, text) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (text != null) e.textContent = text;
    return e;
  }
  function render(box, res) {
    box.textContent = '';
    box.hidden = false;
    if (res.kind === 'needInput') { box.appendChild(el('p', 'sizematch-msg', T.needInput)); return; }
    if (res.kind === 'outside') { box.appendChild(el('p', 'sizematch-msg', T.outside)); return; }
    var names = res.sizes.map(function (s) { return s.size; }).join(T.or || ' or ');
    var key = res.kind === 'match' ? 'match' : res.kind === 'between' ? 'between' : 'closest';
    box.appendChild(el('p', 'sizematch-headline', fmt(T[key], names)));
    res.sizes.forEach(function (s) {
      var ul = el('ul', 'sizematch-why');
      if (res.sizes.length > 1) ul.appendChild(el('li', 'sizematch-size', s.size));
      res.provided.forEach(function (m) {
        var d = s.detail[m], text;
        if (d.side === 'none') text = T.notOnChart;
        else if (d.side === 'in') text = fmt(T.inRange, d.range[0], d.range[1]);
        else text = fmt(T[d.side], (Math.round(d.gap * 10) / 10) + ' ' + (m === 'weight' ? T.kg : T.cm));
        ul.appendChild(el('li', d.side === 'in' ? 'is-in' : 'is-out', fmt(T.line || '%1$s: %2$s', T[m] || m, text)));
      });
      box.appendChild(ul);
    });
    if (res.basis === 'hwOnly') box.appendChild(el('p', 'sizematch-note', T.weakOnly));
    if (res.basis === 'bodyFirst') box.appendChild(el('p', 'sizematch-note', T.bodyFirst));
  }
  function init(root) {
    var chart;
    try { chart = JSON.parse(root.getAttribute('data-chart')); } catch (e) { return; }
    var form = root.querySelector('.sizematch-form');
    var box = root.querySelector('.sizematch-result');
    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      var input = {};
      Array.prototype.forEach.call(form.querySelectorAll('input[name]'), function (i) {
        var v = parseFloat(String(i.value).replace(/[\u06F0-\u06F9]/g, function (c) { return c.charCodeAt(0) - 0x06F0; }).replace(/[\u0660-\u0669]/g, function (c) { return c.charCodeAt(0) - 0x0660; }).replace('٫', '.'));
        if (!isNaN(v)) input[i.name] = v;
      });
      render(box, Core.evaluate(chart, input));
    });
  }
  function boot() { Array.prototype.forEach.call(document.querySelectorAll('.sizematch'), init); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
})();
