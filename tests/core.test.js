const test = require('node:test');
const assert = require('node:assert');
const { evaluate } = require('../sizematch/assets/sizematch-core.js');

// FICTIONAL chart, same as the admin example
const chart = [
  { size: 'S', ranges: { height: [155, 165], weight: [45, 57], chest: [82, 88], waist: [66, 72] } },
  { size: 'M', ranges: { height: [163, 173], weight: [55, 68], chest: [88, 96], waist: [72, 80] } },
  { size: 'L', ranges: { height: [170, 180], weight: [66, 80], chest: [96, 104], waist: [80, 88] } },
  { size: 'XL', ranges: { height: [176, 188], weight: [78, 95], chest: [104, 112], waist: [88, 96] } },
];
const names = r => r.sizes.map(s => s.size);

test('no input asks for numbers', () => {
  assert.strictEqual(evaluate(chart, {}).kind, 'needInput');
  assert.strictEqual(evaluate(chart, { height: NaN }).kind, 'needInput');
});
test('height and weight inside one size, flagged as weaker basis', () => {
  const r = evaluate(chart, { height: 168, weight: 62 });
  assert.strictEqual(r.kind, 'match'); assert.deepStrictEqual(names(r), ['M']); assert.strictEqual(r.basis, 'hwOnly');
});
test('overlapping ranges report both sizes, never a forced pick', () => {
  const r = evaluate(chart, { height: 164, weight: 56 });
  assert.strictEqual(r.kind, 'between'); assert.deepStrictEqual(names(r), ['S', 'M']);
});
test('body measurements decide when height/weight disagree', () => {
  const r = evaluate(chart, { chest: 100, waist: 84, height: 165, weight: 60 });
  assert.strictEqual(r.kind, 'match'); assert.deepStrictEqual(names(r), ['L']); assert.strictEqual(r.basis, 'bodyFirst');
});
test('no exact fit gives closest, with direction of the gap', () => {
  const r = evaluate(chart, { chest: 97, waist: 79 });
  assert.strictEqual(r.kind, 'closest');
  const s = r.sizes[0];
  assert.ok(['M', 'L'].includes(s.size));
  assert.ok(['above', 'below'].includes(s.detail.chest.side) || ['above', 'below'].includes(s.detail.waist.side));
});
test('far outside the chart says so instead of guessing', () => {
  assert.strictEqual(evaluate(chart, { chest: 140 }).kind, 'outside');
  assert.strictEqual(evaluate(chart, { height: 120, weight: 25 }).kind, 'outside');
});
test('measure missing from chart is reported, not used', () => {
  const r = evaluate(chart, { hip: 100 });
  assert.strictEqual(r.kind, 'outside');
  const r2 = evaluate(chart, { hip: 100, chest: 90 });
  assert.deepStrictEqual(names(r2), ['M']); assert.strictEqual(r2.sizes[0].detail.hip.side, 'none');
});
