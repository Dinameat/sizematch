/* SizeMatch core: pure comparison of shopper numbers with a store's size chart.
 * No network, no storage. Works in browsers and in Node (for tests). */
(function (root) {
  'use strict';
  var BODY = ['chest', 'waist', 'hip'];
  var HW = ['height', 'weight'];
  var OUTSIDE_LIMIT = 1; // more than one full range-width away on the best size = outside chart

  function distance(v, range) {
    var min = range[0], max = range[1];
    var width = Math.max(max - min, 1);
    if (v < min) return { d: (min - v) / width, side: 'below', gap: min - v };
    if (v > max) return { d: (v - max) / width, side: 'above', gap: v - max };
    return { d: 0, side: 'in', gap: 0 };
  }

  function evaluate(chart, input) {
    var provided = Object.keys(input).filter(function (k) {
      return typeof input[k] === 'number' && isFinite(input[k]) && input[k] > 0;
    });
    if (!provided.length) return { kind: 'needInput' };
    var hasBody = provided.some(function (m) { return BODY.indexOf(m) >= 0; });
    var scored = [];
    chart.forEach(function (row, idx) {
      var body = 0, hw = 0, used = 0, detail = {};
      provided.forEach(function (m) {
        var r = row.ranges[m];
        if (!r) { detail[m] = { side: 'none' }; return; }
        var x = distance(input[m], r);
        x.range = r;
        detail[m] = x;
        used++;
        if (BODY.indexOf(m) >= 0) body += x.d; else hw += x.d;
      });
      if (used) scored.push({ size: row.size, idx: idx, body: body, hw: hw, detail: detail });
    });
    if (!scored.length) return { kind: 'outside', provided: provided };
    var exact = scored.filter(function (s) { return s.body === 0 && s.hw === 0; });
    var basis = hasBody ? 'body' : 'hwOnly';
    if (exact.length) {
      return { kind: exact.length === 1 ? 'match' : 'between', sizes: exact, basis: basis, provided: provided };
    }
    scored.sort(function (a, b) {
      return hasBody ? (a.body - b.body) || (a.hw - b.hw) || (a.idx - b.idx)
                     : (a.hw - b.hw) || (a.idx - b.idx);
    });
    var best = scored[0];
    var bestKey = hasBody ? best.body : best.hw;
    if (bestKey > OUTSIDE_LIMIT) return { kind: 'outside', provided: provided };
    // body measurements fit one size; height/weight disagree -> still that size, flagged by basis
    if (hasBody && best.body === 0) {
      var bodyExact = scored.filter(function (s) { return s.body === 0; });
      return { kind: bodyExact.length === 1 ? 'match' : 'between', sizes: bodyExact, basis: 'bodyFirst', provided: provided };
    }
    var ties = scored.filter(function (s) {
      return hasBody ? s.body === best.body && s.hw === best.hw : s.hw === best.hw;
    });
    return { kind: 'closest', sizes: ties, basis: basis, provided: provided };
  }

  var api = { evaluate: evaluate, distance: distance, BODY: BODY, HW: HW };
  if (typeof module !== 'undefined' && module.exports) module.exports = api;
  else root.SizeMatchCore = api;
})(this);
